<?php

namespace App\Services;

use App\Models\Session;
use App\Models\SessionGuest;
use Carbon\Carbon;

class BillingService
{
    public function calculateBillableMinutes($totalMinutes): int
    {
        if ($totalMinutes <= 60) {
            return 60;
        }

        $remainder = $totalMinutes % 60;
        if ($remainder == 0) {
            return $totalMinutes;
        }

        if ($remainder <= 15) {
            return $totalMinutes - $remainder;
        }

        // if remainder >= 16
        return $totalMinutes - $remainder + 60;
    }

    public function calculateSegmentMinutes($segments, $endTime = null): int
    {
        $total = 0;
        foreach ($segments as $segment) {
            $end = $segment->end_time ?? $endTime ?? now();
            $total += Carbon::parse($segment->start_time)->diffInMinutes(Carbon::parse($end));
        }
        return $total;
    }

    public function calculateTimeCost($segments, $billableMinutes, $totalMinutes): array
    {
        if ($totalMinutes <= 0) {
            return [
                'raw_cost' => 0,
                'time_cost' => 0,
                'breakdown' => []
            ];
        }

        $rawCost = 0;
        $breakdown = [];

        foreach ($segments as $segment) {
            $start = Carbon::parse($segment->start_time);
            $end = Carbon::parse($segment->end_time ?? now());
            $minutes = $start->diffInMinutes($end);

            $ratePerHour = (float) $segment->price_per_hour_snapshot;
            $ratePerMinute = $ratePerHour / 60;
            $segmentCost = $minutes * $ratePerMinute;

            $rawCost += $segmentCost;
            $breakdown[] = [
                'room' => $segment->room->name ?? 'غرفة غير معروفة',
                'minutes' => $minutes,
                'rate' => $ratePerHour,
                'cost' => $segmentCost
            ];
        }

        $multiplier = $billableMinutes / $totalMinutes;
        $timeCost = $rawCost * $multiplier;

        return [
            'raw_cost' => $rawCost,
            'time_cost' => $timeCost,
            'breakdown' => $breakdown
        ];
    }

    public function calculateSessionBill(Session $session, $forCheckout = false): array
    {
        $session->load(['segments.room', 'customer', 'orders', 'guests', 'payments', 'discountAdjustments']);

        $totalMinutes = $this->calculateSegmentMinutes($session->segments);
        $billableMinutes = $this->calculateBillableMinutes($totalMinutes);
        $timeCalc = $this->calculateTimeCost($session->segments, $billableMinutes, $totalMinutes);

        $memberDiscount = 0;
        if ($session->customer->is_member) {
            $memberDiscount = $timeCalc['time_cost'] * (float)$session->customer->membership_discount_rate;
        }
        $timeNet = $timeCalc['time_cost'] - $memberDiscount;

        $productsCost = $session->orders->sum(fn($o) => $o->qty_remaining * $o->price_at_purchase);

        $unpaidGuestsTotal = $session->guests
            ->whereNotNull('left_at')
            ->where('is_paid', false)
            ->sum('total');

        $manualDiscountTotal = $session->discountAdjustments
            ->whereNull('session_guest_id')
            ->sum('computed_amount');

        $alreadyPaid = $session->payments->sum('amount');

        // Placeholders for coupon and points (to be implemented in Prompt 56 and 54)
        $couponDiscount = (float)($session->coupon_discount_amount ?? 0);
        $pointsDiscount = (float)($session->points_discount_amount ?? 0);

        $grossTotal = $timeNet + $productsCost + $unpaidGuestsTotal;
        $netTotal = max(0, $grossTotal - $manualDiscountTotal - $couponDiscount - $pointsDiscount);
        $remainingToPay = max(0, $netTotal - $alreadyPaid);

        return [
            'total_minutes' => $totalMinutes,
            'billable_minutes' => $billableMinutes,
            'time_raw' => $timeCalc['raw_cost'],
            'time_cost' => $timeCalc['time_cost'],
            'time_net' => $timeNet,
            'member_discount' => $memberDiscount,
            'products_cost' => $productsCost,
            'unpaid_guests_total' => $unpaidGuestsTotal,
            'manual_discount' => $manualDiscountTotal,
            'coupon_discount' => $couponDiscount,
            'points_discount' => $pointsDiscount,
            'already_paid' => $alreadyPaid,
            'net_total' => $netTotal,
            'remaining' => $remainingToPay,
            'estimated_points' => floor($netTotal / 10), // Placeholder rate
        ];
    }

    public function calculateGuestBill(Session $session, SessionGuest $guest): array
    {
        $guestMinutes = Carbon::parse($guest->joined_at)->diffInMinutes(Carbon::parse($guest->left_at ?? now()));
        $guestBillable = $this->calculateBillableMinutes($guestMinutes);

        $guestRawTimeCost = 0;
        foreach ($session->segments as $segment) {
            $segStart = Carbon::parse($segment->start_time);
            $segEnd = Carbon::parse($segment->end_time ?? now());
            $guestStart = Carbon::parse($guest->joined_at);
            $guestEnd = Carbon::parse($guest->left_at ?? now());

            // Overlap calculation
            $overlapStart = $guestStart->max($segStart);
            $overlapEnd = $guestEnd->min($segEnd);

            if ($overlapStart->lessThan($overlapEnd)) {
                $overlapMinutes = $overlapStart->diffInMinutes($overlapEnd);
                $guestRawTimeCost += $overlapMinutes * ((float)$segment->price_per_hour_snapshot / 60);
            }
        }

        $guestTimeCost = $guestMinutes > 0 ? ($guestRawTimeCost * ($guestBillable / $guestMinutes)) : 0;

        $memberDiscount = 0;
        if ($session->customer->is_member) {
            $memberDiscount = $guestTimeCost * (float)$session->customer->membership_discount_rate;
        }
        $guestTimeNet = $guestTimeCost - $memberDiscount;

        $guestProductsCost = $guest->allocations->sum(fn($a) => $a->qty_allocated * $a->unit_price_snapshot);

        $guestManualDiscount = $session->discountAdjustments
            ->where('session_guest_id', $guest->id)
            ->sum('computed_amount');

        $total = max(0, $guestTimeNet + $guestProductsCost - $guestManualDiscount);

        return [
            'minutes' => $guestMinutes,
            'billable' => $guestBillable,
            'time_raw' => $guestRawTimeCost,
            'time_cost' => $guestTimeCost,
            'time_net' => $guestTimeNet,
            'member_discount' => $memberDiscount,
            'products_cost' => $guestProductsCost,
            'manual_discount' => $guestManualDiscount,
            'total' => $total,
        ];
    }
}
