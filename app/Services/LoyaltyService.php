<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\LoyaltySetting;
use App\Models\LoyaltyTransaction;
use App\Services\AuditService;
use Illuminate\Support\Facades\DB;
use Exception;

class LoyaltyService
{
    public function earnPoints(Customer $customer, $paidAmount, $sessionId, $paymentId): int
    {
        if (LoyaltySetting::get('earning_enabled') !== 'true') {
            return 0;
        }

        $rate = (float) LoyaltySetting::get('points_per_amount', 10);
        $points = floor($paidAmount / $rate);

        if ($points <= 0) return 0;

        $transaction = LoyaltyTransaction::create([
            'customer_id' => $customer->id,
            'session_id' => $sessionId,
            'payment_id' => $paymentId,
            'type' => 'earned',
            'points' => $points,
            'balance_after' => $customer->loyalty_points + $points,
            'description' => "نقاط مكتسبة من جلسة #{$sessionId}",
        ]);

        $customer->increment('loyalty_points', $points);
        $customer->increment('lifetime_points', $points);
        $customer->update(['points_last_activity_at' => now()]);

        return $points;
    }

    public function redeemPoints(Customer $customer, $points, $sessionId): float
    {
        if (LoyaltySetting::get('redemption_enabled') !== 'true') {
            throw new Exception('استبدال النقاط معطل حالياً');
        }

        $minRedeem = (int) LoyaltySetting::get('min_redeem_points', 50);
        if ($points < $minRedeem) {
            throw new Exception("الحد الأدنى للاستبدال هو {$minRedeem} نقطة");
        }

        if ($points > $customer->loyalty_points) {
            throw new Exception('رصيد النقاط غير كافٍ');
        }

        $valuePerPoint = (float) LoyaltySetting::get('amount_per_point_redeem', 0.10);
        $moneyValue = $points * $valuePerPoint;

        LoyaltyTransaction::create([
            'customer_id' => $customer->id,
            'session_id' => $sessionId,
            'type' => 'redeemed',
            'points' => -$points,
            'balance_after' => $customer->loyalty_points - $points,
            'description' => "استبدال نقاط في جلسة #{$sessionId}",
        ]);

        $customer->decrement('loyalty_points', $points);
        $customer->update(['points_last_activity_at' => now()]);

        return $moneyValue;
    }

    public function adjustPoints(Customer $customer, $type, $points, $reason, $staffId): void
    {
        // adjusted_add or adjusted_deduct
        $actualPoints = ($type === 'adjusted_add') ? abs($points) : -abs($points);

        if ($type === 'adjusted_deduct' && abs($points) > $customer->loyalty_points) {
            $actualPoints = -$customer->loyalty_points;
        }

        LoyaltyTransaction::create([
            'customer_id' => $customer->id,
            'type' => $type,
            'points' => $actualPoints,
            'balance_after' => $customer->loyalty_points + $actualPoints,
            'description' => $reason,
            'created_by_staff_id' => $staffId,
        ]);

        $customer->increment('loyalty_points', $actualPoints);
        $customer->update(['points_last_activity_at' => now()]);

        AuditService::log($staffId, 'points_manually_adjusted', 'customer', $customer->id, [
            'type' => $type,
            'points' => $actualPoints,
            'reason' => $reason
        ]);
    }
}
