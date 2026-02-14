<?php

namespace App\Services;

use App\Models\Session;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Customer;
use App\Models\LoyaltyTransaction;
use App\Models\LoyaltySetting;
use App\Services\AuditService;
use App\Services\BillingService;
use App\Services\CouponService;
use App\Services\LoyaltyService;
use Illuminate\Support\Facades\DB;
use Exception;

class CheckoutService
{
    protected $billingService;
    protected $couponService;
    protected $loyaltyService;

    public function __construct(BillingService $billingService, CouponService $couponService, LoyaltyService $loyaltyService)
    {
        $this->billingService = $billingService;
        $this->couponService = $couponService;
        $this->loyaltyService = $loyaltyService;
    }

    public function processCheckout(Session $session, array $paymentData, $couponCode = null, $pointsToRedeem = 0, $staffId)
    {
        return DB::transaction(function () use ($session, $paymentData, $couponCode, $pointsToRedeem, $staffId) {
            $session = Session::lockForUpdate()->findOrFail($session->id);

            if ($session->status !== 'open') {
                throw new Exception('هذه الجلسة مغلقة بالفعل');
            }

            $staff = \App\Models\Staff::findOrFail($staffId);
            $shift = $staff->currentShift();
            if (!$shift) {
                throw new Exception('يجب فتح شفت قبل إتمام عملية الدفع');
            }

            // 1. Auto-close remaining inside guests
            foreach ($session->guests()->whereNull('left_at')->get() as $guest) {
                // For auto-close, we don't force product allocation here in this simplified version,
                // but in a real app, you might want to alert if products are unallocated.

                $guest->update([
                    'left_at' => now(),
                    'closed_at' => now(),
                    'closed_by_staff_id' => $staffId,
                ]);

                $guestBill = $this->billingService->calculateGuestBill($session, $guest);
                $guest->update([
                    'time_cost' => $guestBill['time_net'],
                    'products_cost' => $guestBill['products_cost'],
                    'total' => $guestBill['total'],
                ]);
            }

            // 2. Close last segment
            $lastSegment = $session->segments()->whereNull('end_time')->first();
            if ($lastSegment) {
                $lastSegment->update(['end_time' => now()]);
            }

            // 3. Apply coupon if provided
            if ($couponCode) {
                $coupon = $this->couponService->validate($couponCode, $session->customer_id);
                // We'll calculate the actual discount amount during final billing calc
                $session->coupon_code_id = $coupon->id;
            }

            // 4. Apply points redemption
            if ($pointsToRedeem > 0) {
                $moneyValue = $this->loyaltyService->redeemPoints($session->customer, $pointsToRedeem, $session->id);
                $session->points_discount_amount = $moneyValue;
            }

            // 5. Final bill calculation
            // Re-fetch billing with forCheckout=true
            $finalBill = $this->billingService->calculateSessionBill($session, true);

            // If coupon was set, we need to record usage
            if ($session->coupon_code_id) {
                $coupon = \App\Models\CouponCode::find($session->coupon_code_id);
                $discountData = $this->couponService->calculateDiscount($coupon, $finalBill['time_net'], $finalBill['products_cost']);

                $this->couponService->apply($coupon, $session->id, $session->customer_id, $discountData['discount'], $discountData['commission'], $staffId);

                $session->coupon_discount_amount = $discountData['discount'];
                // Recalculate net total after coupon
                $finalBill = $this->billingService->calculateSessionBill($session, true);
            }

            // 6. Store session snapshots
            $session->update([
                'status' => 'closed',
                'closed_at' => now(),
                'closed_by_staff_id' => $staffId,
                'total_minutes' => $finalBill['total_minutes'],
                'billable_minutes' => $finalBill['billable_minutes'],
                'time_cost' => $finalBill['time_cost'],
                'member_discount_amount' => $finalBill['member_discount'],
                'manual_discount_amount' => $finalBill['manual_discount'],
                'products_cost' => $finalBill['products_cost'],
                'total' => $finalBill['net_total'],
            ]);

            // 7. Create Payment
            $payment = Payment::create([
                'session_id' => $session->id,
                'shift_id' => $shift->id,
                'method' => $paymentData['method'],
                'amount' => $finalBill['remaining'],
                'reference' => $paymentData['reference'] ?? null,
                'received_by_staff_id' => $staffId,
                'paid_at' => now(),
            ]);

            // 8. Earn loyalty points
            $pointsEarned = $this->loyaltyService->earnPoints($session->customer, $finalBill['remaining'], $session->id, $payment->id);
            $session->update(['points_earned' => $pointsEarned]);

            // 9. Update customer stats
            $session->customer->refreshStats();
            $session->customer->update(['last_visit_at' => now()]);

            // 10. Update room cleaning status
            $lastRoomId = $lastSegment ? $lastSegment->room_id : null;
            if ($lastRoomId) {
                Room::where('id', $lastRoomId)->update(['cleaning_status' => 'needs_cleaning']);
            }

            AuditService::log($staffId, 'session_closed', 'session', $session->id, [
                'total' => $finalBill['net_total'],
                'points_earned' => $pointsEarned
            ]);

            return $session;
        });
    }
}
