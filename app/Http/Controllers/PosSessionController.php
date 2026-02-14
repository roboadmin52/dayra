<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Booking;
use App\Models\Room;
use App\Models\Session;
use App\Services\SessionService;
use App\Services\BillingService;
use Illuminate\Http\Request;

class PosSessionController extends Controller
{
    protected $sessionService;
    protected $billingService;

    public function __construct(SessionService $sessionService, BillingService $billingService)
    {
        $this->sessionService = $sessionService;
            $this->billingService = $billingService;
    }

    public function create(Request $request)
    {
        $customer = Customer::findOrFail($request->customer_id);
        $booking = $request->booking_id ? Booking::with('room')->findOrFail($request->booking_id) : null;
        $rooms = Room::available()->orderBy('sort_order')->get();

        return view('pos.sessions.create', compact('customer', 'booking', 'rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'room_id' => 'required|exists:rooms,id',
            'party_size' => 'required|integer|min:1',
            'booking_id' => 'nullable|exists:bookings,id',
        ]);

        try {
            $session = $this->sessionService->createSession(
                $request->customer_id,
                $request->room_id,
                $request->party_size,
                auth()->id(),
                $request->booking_id
            );

            return redirect()->route('pos.sessions.show', $session->id)->with('success', 'تم بدء الجلسة بنجاح');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Session $session)
    {
        $session->load([
            'customer',
            'segments.room',
            'guests.allocations',
            'orders.product',
            'payments',
            'discountAdjustments'
        ]);

        $billing = $this->billingService->calculateSessionBill($session);
        $rooms = Room::available()->where('id', '!=', $session->segments->last()->room_id)->get();

        return view('pos.sessions.show', compact('session', 'billing', 'rooms'));
    }

    public function billingData(Session $session)
    {
        return response()->json($this->billingService->calculateSessionBill($session));
    }

    public function changeRoom(Request $request, Session $session)
    {
        $request->validate(['new_room_id' => 'required|exists:rooms,id']);

        try {
            $this->sessionService->changeRoom($session->id, $request->new_room_id, auth()->id());
            return back()->with('success', 'تم تغيير الغرفة بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
