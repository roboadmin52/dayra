<?php

namespace App\Http\Controllers;

use App\Models\Session;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;

class PosController extends Controller
{
    public function dashboard()
    {
        $openSessions = Session::with(['customer', 'segments.room'])->open()->get();

        $todayBookingsCount = Booking::today()->count();
        $pendingBookingsCount = Booking::today()->byStatus('pending')->count();
        $confirmedBookingsCount = Booking::today()->byStatus('confirmed')->count();

        $shift = auth()->user()->currentShift();
        $shiftRevenue = $shift ? Payment::where('shift_id', $shift->id)->sum('amount') : 0;

        $lowStockCount = Product::active()->lowStock()->count();
        $staleSessionsCount = Session::stale(8)->count();

        $nextBooking = Booking::with(['customer', 'room'])
            ->where('status', 'confirmed')
            ->where('start_time', '>', now())
            ->orderBy('start_time')
            ->first();

        return view('pos.dashboard', compact(
            'openSessions',
            'todayBookingsCount',
            'pendingBookingsCount',
            'confirmedBookingsCount',
            'shiftRevenue',
            'lowStockCount',
            'staleSessionsCount',
            'nextBooking'
        ));
    }

    public function dashboardData()
    {
        $openSessions = Session::with(['customer', 'segments.room'])->open()->get();
        $todayBookingsCount = Booking::today()->count();
        $pendingBookingsCount = Booking::today()->byStatus('pending')->count();
        $shift = auth()->user()->currentShift();
        $shiftRevenue = $shift ? Payment::where('shift_id', $shift->id)->sum('amount') : 0;
        $lowStockCount = Product::active()->lowStock()->count();
        $staleSessionsCount = Session::stale(8)->count();

        return response()->json([
            'openSessions' => $openSessions,
            'stats' => [
                'open_sessions_count' => $openSessions->count(),
                'today_bookings' => "{$todayBookingsCount} ({$pendingBookingsCount} بانتظار)",
                'shift_revenue' => number_format($shiftRevenue, 2),
                'alerts_count' => $lowStockCount + $staleSessionsCount
            ]
        ]);
    }
}
