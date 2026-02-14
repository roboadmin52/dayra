<?php

namespace App\Http\Controllers;

use App\Models\Session;
use App\Services\CheckoutService;
use App\Services\BillingService;
use App\Services\CouponService;
use App\Services\WhatsAppService;
use App\Models\FeedbackToken;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class PosCheckoutController extends Controller
{
    protected $checkoutService;
    protected $billingService;
    protected $couponService;

    public function __construct(CheckoutService $checkoutService, BillingService $billingService, CouponService $couponService)
    {
        $this->checkoutService = $checkoutService;
        $this->billingService = $billingService;
        $this->couponService = $couponService;
    }

    public function show(Session $session)
    {
        if ($session->status !== 'open') {
            return redirect()->route('pos.dashboard')->with('error', 'هذه الجلسة مغلقة بالفعل');
        }

        $billing = $this->billingService->calculateSessionBill($session, true);

        return view('pos.checkout.show', compact('session', 'billing'));
    }

    public function process(Request $request, Session $session)
    {
        $request->validate([
            'method' => 'required|in:cash,instapay',
            'reference' => 'nullable|string',
            'coupon_code' => 'nullable|string',
            'points_to_redeem' => 'nullable|integer|min:0',
        ]);

        try {
            $this->checkoutService->processCheckout(
                $session,
                $request->only(['method', 'reference']),
                $request->coupon_code,
                (int) $request->points_to_redeem,
                auth()->id()
            );

            return redirect()->route('pos.sessions.done', $session->id)->with('success', 'تم إغلاق الجلسة بنجاح');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function validateCoupon(Request $request, Session $session)
    {
        $request->validate(['code' => 'required|string']);

        try {
            $coupon = $this->couponService->validate($request->code, $session->customer_id);
            $bill = $this->billingService->calculateSessionBill($session, true);
            $discountData = $this->couponService->calculateDiscount($coupon, $bill['time_net'], $bill['products_cost']);

            return response()->json([
                'success' => true,
                'discount' => $discountData['discount'],
                'message' => 'تم تطبيق الكود بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function done(Session $session, WhatsAppService $whatsAppService)
    {
        $session->load(['customer', 'payments', 'segments.room']);

        $token = Str::random(64);
        $fbToken = FeedbackToken::create([
            'session_id' => $session->id,
            'token' => $token,
            'expires_at' => now()->addDays(7)
        ]);

        $feedbackUrl = route('feedback.show', $token);
        $whatsappLink = $whatsAppService->thankYouWithFeedback($session, $feedbackUrl);

        return view('pos.checkout.done', compact('session', 'whatsappLink'));
    }
}
