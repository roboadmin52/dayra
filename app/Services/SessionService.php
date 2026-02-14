<?php

namespace App\Services;

use App\Models\Session;
use App\Models\SessionRoomSegment;
use App\Models\SessionGuest;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Room;
use App\Services\AuditService;
use Illuminate\Support\Facades\DB;
use Exception;

class SessionService
{
    public function createSession($customerId, $roomId, $partySize, $staffId, $bookingId = null)
    {
        return DB::transaction(function () use ($customerId, $roomId, $partySize, $staffId, $bookingId) {
            $customer = Customer::findOrFail($customerId);
            $room = Room::findOrFail($roomId);
            $staff = \App\Models\Staff::findOrFail($staffId);

            // 1. Check staff has open shift
            if (!$staff->hasOpenShift()) {
                throw new Exception('يجب فتح شفت أولاً قبل بدء جلسة جديدة');
            }

            // 2. Blacklist check
            if ($customer->isBlacklisted() && !$staff->isAdmin()) {
                throw new Exception('العميل محظور. يتطلب موافقة المدير لبدء الجلسة');
            }

            if ($customer->isBlacklisted() && $staff->isAdmin()) {
                AuditService::log($staffId, 'blacklist_override_checkin', 'customer', $customer->id);
            }

            // 3. Check customer doesn't have another open session
            if (Session::where('customer_id', $customerId)->where('status', 'open')->exists()) {
                throw new Exception('العميل لديه جلسة مفتوحة بالفعل');
            }

            // 4. Create Session
            $session = Session::create([
                'customer_id' => $customerId,
                'opened_at' => now(),
                'opened_by_staff_id' => $staffId,
                'party_size' => $partySize,
                'status' => 'open',
                'booking_id' => $bookingId,
            ]);

            // 5. Create first SessionRoomSegment
            SessionRoomSegment::create([
                'session_id' => $session->id,
                'room_id' => $roomId,
                'start_time' => now(),
                'price_per_hour_snapshot' => $room->price_per_hour,
            ]);

            // 6. Create SessionGuests
            for ($i = 1; $i <= $partySize; $i++) {
                SessionGuest::create([
                    'session_id' => $session->id,
                    'label' => "ضيف {$i}",
                    'joined_at' => now(),
                ]);
            }

            // 7. If booking_id: update booking
            if ($bookingId) {
                $booking = Booking::findOrFail($bookingId);
                $booking->update(['status' => 'checked_in']);
                AuditService::log($staffId, 'booking_checked_in', 'booking', $booking->id);
            }

            // 8. Update customer stats
            $customer->update([
                'total_visits' => $customer->total_visits + 1,
                'last_visit_at' => now(),
            ]);

            // 9. Update room (ensure it's active/ready)
            // No action needed if already ready, but typically room becomes "in use"
            // cleaning_status is 'ready' or 'needs_cleaning'
            // When session starts, it's 'ready' (being used). When it ends, it becomes 'needs_cleaning'.

            AuditService::log($staffId, 'session_opened', 'session', $session->id);

            return $session;
        });
    }

    public function changeRoom($sessionId, $newRoomId, $staffId)
    {
        return DB::transaction(function () use ($sessionId, $newRoomId, $staffId) {
            $session = Session::lockForUpdate()->findOrFail($sessionId);
            $newRoom = Room::findOrFail($newRoomId);

            $currentSegment = $session->segments()->whereNull('end_time')->first();
            if (!$currentSegment) {
                throw new Exception('لا يوجد غرفة نشطة حالياً لهذه الجلسة');
            }

            if ($currentSegment->room_id == $newRoomId) {
                throw new Exception('الجلسة موجودة بالفعل في هذه الغرفة');
            }

            $oldRoomId = $currentSegment->room_id;

            // Close current segment
            $currentSegment->update(['end_time' => now()]);

            // Create new segment
            SessionRoomSegment::create([
                'session_id' => $session->id,
                'room_id' => $newRoomId,
                'start_time' => now(),
                'price_per_hour_snapshot' => $newRoom->price_per_hour,
            ]);

            // Update old room cleaning status
            $otherSessionsInOldRoom = Session::where('status', 'open')
                ->where('id', '!=', $sessionId)
                ->whereHas('segments', fn($q) => $q->where('room_id', $oldRoomId)->whereNull('end_time'))
                ->exists();

            if (!$otherSessionsInOldRoom) {
                Room::where('id', $oldRoomId)->update(['cleaning_status' => 'needs_cleaning']);
            }

            AuditService::log($staffId, 'room_changed', 'session', $session->id, [
                'from_room' => $oldRoomId,
                'to_room' => $newRoomId
            ]);

            return $session;
        });
    }
}
