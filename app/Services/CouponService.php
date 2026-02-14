<?php

namespace App\Services;

use App\Models\CouponCode;
use App\Models\CouponUsage;
use App\Services\AuditService;
use Exception;

class CouponService
{
    public function validate($code, $customerId, $sessionTotal = null)
    {
        $coupon = CouponCode::where('code', strtoupper($code))->first();

        if (!$coupon) throw new Exception('كود الخصم غير موجود');
        if (!$coupon->is_active) throw new Exception('كود الخصم غير فعال');

        if (!$coupon->isValid()) throw new Exception('كود الخصم منتهي الصلاحية أو استنفد عدد المرات');

        if (!$coupon->isUsableByCustomer($customerId)) throw new Exception('تم استخدام هذا الكود من قبل من قبل هذا العميل');

        if ($coupon->min_session_total && $sessionTotal !== null && $sessionTotal < $coupon->min_session_total) {
            throw new Exception("الحد الأدنى لاستخدام الكود هو {$coupon->min_session_total} ج.م");
        }

        return $coupon;
    }

    public function calculateDiscount(CouponCode $coupon, $timeNet, $productsCost): array
    {
        $base = 0;
        if ($coupon->discount_scope === 'time') $base = $timeNet;
        elseif ($coupon->discount_scope === 'products') $base = $productsCost;
        else $base = $timeNet + $productsCost;

        $discount = 0;
        if ($coupon->discount_type === 'percentage') {
            $discount = $base * ($coupon->discount_value / 100);
        } else {
            $discount = min($coupon->discount_value, $base);
        }

        $commission = 0;
        if ($coupon->type === 'referral' && $coupon->commission_rate) {
            $commission = ($timeNet + $productsCost) * ($coupon->commission_rate / 100);
        }

        return [
            'discount' => $discount,
            'commission' => $commission
        ];
    }

    public function apply(CouponCode $coupon, $sessionId, $customerId, $discount, $commission, $staffId)
    {
        CouponUsage::create([
            'coupon_code_id' => $coupon->id,
            'session_id' => $sessionId,
            'customer_id' => $customerId,
            'discount_applied' => $discount,
            'commission_amount' => $commission,
            'applied_by_staff_id' => $staffId,
            'used_at' => now(),
        ]);

        $coupon->increment('used_count');

        AuditService::log($staffId, 'coupon_applied', 'session', $sessionId, [
            'coupon_id' => $coupon->id,
            'discount' => $discount
        ]);
    }
}
