<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\Payment;
use App\Services\ShiftService;
use Illuminate\Http\Request;

class AdminShiftController extends Controller
{
    protected $shiftService;

    public function __construct(ShiftService $shiftService)
    {
        $this->shiftService = $shiftService;
    }

    public function index(Request $request)
    {
        $query = Shift::with('staff')->orderBy('opened_at', 'desc');

        if ($request->filled('staff_id')) {
            $query->where('staff_id', $request->staff_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('opened_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('opened_at', '<=', $request->date_to);
        }

        $shifts = $query->paginate(20);
        $staffMembers = \App\Models\Staff::all();

        return view('admin.shifts.index', compact('shifts', 'staffMembers'));
    }

    public function show(Shift $shift)
    {
        $shift->load(['staff', 'overrideByStaff', 'payments.session.customer']);
        return view('admin.shifts.show', compact('shift'));
    }

    public function forceClose(Request $request, Shift $shift)
    {
        $request->validate([
            'counted_cash' => 'required|numeric|min:0',
            'override_reason' => 'required|string|min:5',
        ]);

        try {
            $this->shiftService->forceClose($shift->id, auth()->id(), $request->counted_cash, $request->override_reason);
            return back()->with('success', 'تم إغلاق الشفت إجبارياً بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
