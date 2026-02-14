<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Services\BookingService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class PosBookingController extends Controller
{
    protected $bookingService;
    protected $whatsAppService;

    public function __construct(BookingService $bookingService, WhatsAppService $whatsAppService)
    {
        $this->bookingService = $bookingService;
        $this->whatsAppService = $whatsAppService;
    }

    public function index(Request $request)
    {
        $query = Booking::with(['customer', 'room'])->orderBy('start_time', 'asc');

        // Filters
        if ($request->filled('date')) {
            $query->whereDate('start_time', $request->date);
        }
        if ($request->filled('room_id')) {
            $query->where('room_id', $request->room_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->whereHas('customer', function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%");
            });
        }

        // Quick Tabs
        if ($request->tab === 'pending') $query->where('status', 'pending');
        elseif ($request->tab === 'confirmed') $query->where('status', 'confirmed');
        elseif ($request->tab === 'today') $query->whereDate('start_time', now()->toDateString());
        elseif ($request->tab === 'upcoming') $query->where('start_time', '>', now());

        $bookings = $query->paginate(20);
        $rooms = Room::active()->get();

        return view('pos.bookings.index', compact('bookings', 'rooms'));
    }

    public function sendConfirmation(Booking $booking)
    {
        $booking->update(['confirmation_sent_at' => now(), 'confirmation_sent_by_staff_id' => auth()->id()]);
        $link = $this->whatsAppService->bookingConfirmationRequest($booking);
        return response()->json(['link' => $link]);
    }

    public function confirm(Booking $booking)
    {
        try {
            $this->bookingService->confirmBooking($booking->id, auth()->id());
            return back()->with('success', 'تم تأكيد الحجز بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function reject(Request $request, Booking $booking)
    {
        try {
            $this->bookingService->rejectBooking($booking->id, auth()->id(), $request->reason);
            return back()->with('success', 'تم رفض الحجز');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function cancel(Request $request, Booking $booking)
    {
        try {
            $this->bookingService->cancelBooking($booking->id, auth()->id(), $request->reason);
            return back()->with('success', 'تم إلغاء الحجز');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
