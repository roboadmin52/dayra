<?php

namespace App\Services;

use App\Models\Shift;
use App\Models\Payment;
use App\Services\AuditService;
use Exception;

class ShiftService
{
    public function openShift($staffId)
    {
        if (Shift::where('staff_id', $staffId)->where('status', 'open')->exists()) {
            throw new Exception('يوجد شفت مفتوح بالفعل لهذا الموظف');
        }

        $shift = Shift::create([
            'staff_id' => $staffId,
            'opened_at' => now(),
            'status' => 'open',
        ]);

        AuditService::log($staffId, 'shift_opened', 'shift', $shift->id);

        return $shift;
    }

    public function closeShift($shiftId, $countedCash, $closeNote = null)
    {
        $shift = Shift::findOrFail($shiftId);

        if ($shift->status !== 'open') {
            throw new Exception('هذا الشفت مغلق بالفعل');
        }

        $expectedCash = Payment::where('shift_id', $shiftId)->where('method', 'cash')->sum('amount');
        $difference = $countedCash - $expectedCash;

        if ($difference != 0) {
            // In the specific requirements for Prompt 31, it says:
            // "If counted_cash != expected_cash: -> Block close: 'النقدي الفعلي لا يتطابق مع المتوقع...'"
            // So I will throw an exception here.
            throw new Exception("النقدي الفعلي لا يتطابق مع المتوقع. الفرق: {$difference} ج.م");
        }

        $shift->update([
            'closed_at' => now(),
            'status' => 'closed',
            'counted_cash' => $countedCash,
            'expected_cash' => $expectedCash,
            'difference' => $difference,
            'close_note' => $closeNote,
        ]);

        AuditService::log($shift->staff_id, 'shift_closed', 'shift', $shift->id);

        return $shift;
    }

    public function forceClose($shiftId, $adminId, $countedCash, $reason)
    {
        $shift = Shift::findOrFail($shiftId);

        $expectedCash = Payment::where('shift_id', $shiftId)->where('method', 'cash')->sum('amount');
        $difference = $countedCash - $expectedCash;

        $shift->update([
            'status' => 'force_closed',
            'closed_at' => now(),
            'counted_cash' => $countedCash,
            'expected_cash' => $expectedCash,
            'difference' => $difference,
            'override_reason' => $reason,
            'override_by_staff_id' => $adminId,
        ]);

        AuditService::log($adminId, 'shift_force_closed', 'shift', $shift->id, [
            'staff_id' => $shift->staff_id,
            'reason' => $reason,
            'difference' => $difference
        ]);

        return $shift;
    }
}
