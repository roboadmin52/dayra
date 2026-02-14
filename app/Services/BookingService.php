<?php

namespace App\Services;

use App\Mail\BookingConfirmedMail;
use App\Mail\BookingReceivedMail;
use App\Models\Booking;
use App\Models\Room;
use App\Models\Session;
use App\Models\Customer;
use App\Models\CouponCode;
use App\Services\AuditService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Exception;

class BookingService
{
    protected $customerService;

    public function __construct(CustomerService $customerService)
    {
        $this->customerService = $customerService;
    }

    public function checkAvailability($room_id, $start, $end, $party_size, $exclude_booking_id = null, $findAlternatives = true)
    {
        return DB::transaction(function () use ($room_id, $start, $end, $party_size, $exclude_booking_id, $findAlternatives) {
            $room = Room::lockForUpdate()->findOrFail($room_id);
            $startTime = Carbon::parse($start);
            $endTime = Carbon::parse($end);

            // 1. Count from open sessions overlapping [start, end)
            // session has segment where segment.room_id = $room_id AND segment overlaps [start, end)
            $sessionsCount = Session::where('status', 'open')
                ->whereHas('segments', function ($q) use ($room_id, $startTime, $endTime) {
                    $q->where('room_id', $room_id)
                      ->where(function ($sub) use ($startTime, $endTime) {
                          $sub->whereNull('end_time')
                              ->orWhere('end_time', '>', $startTime);
                      })
                      ->where('start_time', '<', $endTime);
                })
                ->sum('party_size');

            // 2. Count from bookings overlapping
            $bookingsCount = Booking::where('room_id', $room_id)
                ->whereIn('status', ['pending', 'confirmed'])
                ->where('id', '!=', $exclude_booking_id)
                ->where('start_time', '<', $endTime)
                ->where('end_time', '>', $startTime)
                ->sum('party_size');

            $projected = $sessionsCount + $bookingsCount;

            if ($projected + $party_size <= $room->capacity_soft) {
                return ['available' => true, 'warning' => false];
            }

            if ($projected + $party_size <= $room->capacity_hard) {
                return [
                    'available' => true,
                    'warning' => true,
                    'message' => 'السعة فوق الحد المرن'
                ];
            }

            if (!$findAlternatives) {
                return ['available' => false];
            }

            // Generate alternatives
            $alternatives = $this->generateAlternatives($room, $startTime, $endTime, $party_size);

            return [
                'available' => false,
                'alternatives' => $alternatives
            ];
        });
    }

    private function generateAlternatives(Room $room, Carbon $start, Carbon $end, $party_size)
    {
        $alternatives = [];
        $duration = $start->diffInMinutes($end);

        // a) Other rooms that CAN fit for same time window
        $otherRooms = Room::active()
            ->where('id', '!=', $room->id)
            ->where('capacity_hard', '>=', $party_size)
            ->get();

        foreach ($otherRooms as $otherRoom) {
            $check = $this->checkAvailability($otherRoom->id, $start, $end, $party_size, null, false);
            if ($check['available']) {
                $alternatives[] = [
                    'type' => 'room',
                    'room_id' => $otherRoom->id,
                    'room_name' => $otherRoom->name,
                    'start_time' => $start->toDateTimeString(),
                    'end_time' => $end->toDateTimeString(),
                ];
            }
        }

        // b) Next available 30-min slots in same room (check up to 6 hours ahead)
        $nextSlot = $start->copy()->addMinutes(30);
        $limit = $start->copy()->addHours(6);

        while ($nextSlot->lessThan($limit) && count($alternatives) < 5) {
            $nextEnd = $nextSlot->copy()->addMinutes($duration);
            $check = $this->checkAvailability($room->id, $nextSlot, $nextEnd, $party_size, null, false);
            if ($check['available']) {
                $alternatives[] = [
                    'type' => 'time',
                    'room_id' => $room->id,
                    'room_name' => $room->name,
                    'start_time' => $nextSlot->toDateTimeString(),
                    'end_time' => $nextEnd->toDateTimeString(),
                ];
            }
            $nextSlot->addMinutes(30);
        }

        return $alternatives;
    }

    public function createBooking($data)
    {
        return DB::transaction(function () use ($data) {
            $customer = $this->customerService->findOrCreate($data['phone'], $data['name'], $data['email'] ?? null);

            if ($customer->isBlacklisted()) {
                throw new Exception('عذراً، لا يمكن إجراء حجز لهذا العميل');
            }

            $availability = $this->checkAvailability($data['room_id'], $data['start_time'], $data['end_time'], $data['party_size']);

            if (!$availability['available']) {
                return $availability; // Returns alternatives
            }

            $couponCodeId = null;
            if (!empty($data['coupon_code'])) {
                $coupon = CouponCode::where('code', strtoupper($data['coupon_code']))->active()->first();
                if ($coupon) {
                    $couponCodeId = $coupon->id;
                }
            }

            $booking = Booking::create([
                'room_id' => $data['room_id'],
                'customer_id' => $customer->id,
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'party_size' => $data['party_size'],
                'status' => 'pending',
                'over_soft_warning' => $availability['warning'],
                'coupon_code_id' => $couponCodeId,
                'notes' => $data['notes'] ?? null,
                'created_by_staff_id' => auth()->id(),
            ]);

            AuditService::log(auth()->id(), 'booking_created', 'booking', $booking->id, $data);

            if ($booking->customer->email) {
                Mail::to($booking->customer->email)->queue(new BookingReceivedMail($booking));
            }

            return $booking;
        });
    }

    public function modifyBooking($booking_id, $data)
    {
        return DB::transaction(function () use ($booking_id, $data) {
            $booking = Booking::lockForUpdate()->findOrFail($booking_id);

            if (!in_array($booking->status, ['pending', 'confirmed'])) {
                throw new Exception('لا يمكن تعديل هذا الحجز في حالته الحالية');
            }

            $availability = $this->checkAvailability($data['room_id'], $data['start_time'], $data['end_time'], $data['party_size'], $booking_id);

            if (!$availability['available']) {
                return $availability;
            }

            $oldValues = $booking->only(['room_id', 'start_time', 'end_time', 'party_size']);
            $booking->update([
                'room_id' => $data['room_id'],
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'party_size' => $data['party_size'],
                'over_soft_warning' => $availability['warning'],
                'notes' => $data['notes'] ?? $booking->notes,
            ]);

            AuditService::log(auth()->id(), 'booking_modified', 'booking', $booking->id, ['old' => $oldValues, 'new' => $data]);

            return $booking;
        });
    }

    public function cancelBooking($booking_id, $staff_id, $reason = null)
    {
        $booking = Booking::findOrFail($booking_id);
        $booking->update(['status' => 'canceled']);

        AuditService::log($staff_id, 'booking_canceled', 'booking', $booking->id, ['reason' => $reason]);

        return $booking;
    }

    public function confirmBooking($booking_id, $staff_id)
    {
        $booking = Booking::findOrFail($booking_id);
        $booking->update([
            'status' => 'confirmed',
            'confirmation_decided_at' => now(),
            'confirmation_decided_by_staff_id' => $staff_id,
        ]);

        AuditService::log($staff_id, 'booking_confirmed', 'booking', $booking->id);

        if ($booking->customer->email) {
            Mail::to($booking->customer->email)->queue(new BookingConfirmedMail($booking));
        }

        return $booking;
    }

    public function rejectBooking($booking_id, $staff_id, $reason = null)
    {
        $booking = Booking::findOrFail($booking_id);
        $booking->update([
            'status' => 'rejected',
            'confirmation_decided_at' => now(),
            'confirmation_decided_by_staff_id' => $staff_id,
        ]);

        AuditService::log($staff_id, 'booking_rejected', 'booking', $booking->id, ['reason' => $reason]);

        return $booking;
    }
}
