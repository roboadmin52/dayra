<?php

namespace App\Http\Controllers;

use App\Models\Session;
use App\Models\SessionGuest;
use App\Models\Order;
use App\Services\GuestExitService;
use App\Services\BillingService;
use Illuminate\Http\Request;

class PosGuestController extends Controller
{
    protected $guestExitService;
    protected $billingService;

    public function __construct(GuestExitService $guestExitService, BillingService $billingService)
    {
        $this->guestExitService = $guestExitService;
        $this->billingService = $billingService;
    }

    public function exitForm(Session $session, SessionGuest $guest)
    {
        if ($guest->left_at) {
            return redirect()->route('pos.sessions.show', $session->id)->with('error', 'الضيف غادر بالفعل');
        }

        $orders = Order::with('product')->where('session_id', $session->id)->where('qty_remaining', '>', 0)->get();
        $billEstimate = $this->billingService->calculateGuestBill($session, $guest);

        return view('pos.guests.exit', compact('session', 'guest', 'orders', 'billEstimate'));
    }

    public function processExit(Request $request, Session $session, SessionGuest $guest)
    {
        $request->validate([
            'allocations' => 'nullable|array',
            'is_paid' => 'required|boolean',
            'method' => 'required_if:is_paid,1|in:cash,instapay',
            'unpaid_note' => 'required_if:is_paid,0|string|nullable',
        ]);

        $allocations = $request->input('allocations', []);
        $paymentData = $request->only(['is_paid', 'method', 'reference', 'unpaid_note']);

        try {
            $this->guestExitService->processExit($session, $guest, $allocations, $paymentData, auth()->id());
            return redirect()->route('pos.sessions.show', $session->id)->with('success', 'تم تسجيل خروج الضيف بنجاح');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}
