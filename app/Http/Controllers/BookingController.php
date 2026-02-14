<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Http\Requests\StoreBookingRequest;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function create(Request $request, Room $room = null)
    {
        $rooms = Room::active()->orderBy('sort_order')->get();
        return view('booking.form', compact('rooms', 'room'));
    }

    public function store(StoreBookingRequest $request)
    {
        $data = $request->validated();

        // Prepare timestamps
        $data['start_time'] = $data['date'] . ' ' . $data['start_time'];
        $data['end_time'] = $data['date'] . ' ' . $data['end_time'];

        try {
            $result = $this->bookingService->createBooking($data);

            if (is_array($result) && !$result['available']) {
                return back()->withInput()->with('alternatives', $result['alternatives'])
                             ->with('error', 'الغرفة غير متوفرة في الوقت المختار. يرجى اختيار أحد البدائل التالية:');
            }

            return redirect()->route('booking.confirmation', $result->id);
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function confirmation(Booking $booking)
    {
        $booking->load('customer', 'room');
        return view('booking.confirmation', compact('booking'));
    }
}
