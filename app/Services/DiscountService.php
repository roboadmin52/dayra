<?php

namespace App\Services;

use App\Models\Session;
use App\Models\DiscountAdjustment;
use App\Models\Staff;
use App\Services\AuditService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Exception;

class DiscountService
{
    public function applyDiscount($data, $staffId)
    {
        $staff = Staff::findOrFail($staffId);
        $session = Session::findOrFail($data['session_id']);

        // 1. PIN Verification with Rate Limiting
        $throttleKey = 'pin-attempt:' . $staffId;
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw new Exception("تم تجاوز عدد المحاولات. حاول بعد " . ceil($seconds / 60) . " دقائق");
        }

        if (!Hash::check($data['pin'], $staff->pin_hash)) {
            RateLimiter::hit($throttleKey, 600); // 10 minutes lock
            throw new Exception('رمز PIN غير صحيح');
        }
        RateLimiter::clear($throttleKey);

        // 2. Validate Reason
        if (strlen($data['internal_note']) < 5) {
            throw new Exception('يجب إدخال سبب الخصم (5 أحرف على الأقل)');
        }

        // 3. Calculate Base Amount
        // Fetch current session billing for context
        $billingService = app(BillingService::class);
        $bill = $billingService->calculateSessionBill($session);

        $base = 0;
        if ($data['scope'] === 'time') $base = $bill['time_net'];
        elseif ($data['scope'] === 'products') $base = $bill['products_cost'];
        elseif ($data['scope'] === 'total') $base = $bill['net_total'] + $bill['manual_discount']; // Gross before manual discounts

        // 4. Compute amount
        $computedAmount = 0;
        if ($data['type'] === 'percentage') {
            if ($data['value'] > 100) throw new Exception('النسبة لا يمكن أن تتجاوز 100%');
            $computedAmount = $base * ($data['value'] / 100);
        } else {
            if ($data['value'] > $base) throw new Exception('مبلغ الخصم أكبر من المبلغ الأصلي');
            $computedAmount = $data['value'];
        }

        // 5. Save
        $discount = DiscountAdjustment::create([
            'session_id' => $session->id,
            'session_guest_id' => $data['session_guest_id'] ?? null,
            'scope' => $data['scope'],
            'type' => $data['type'],
            'value' => $data['value'],
            'computed_amount' => $computedAmount,
            'internal_note' => $data['internal_note'],
            'applied_by_staff_id' => $staffId,
        ]);

        AuditService::log($staffId, 'manual_discount_created', 'session', $session->id, [
            'discount_id' => $discount->id,
            'amount' => $computedAmount,
            'reason' => $data['internal_note']
        ]);

        return $discount;
    }
}
