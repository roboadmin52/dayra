<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\Payment;
use App\Models\Session;
use App\Services\ShiftService;
use Illuminate\Http\Request;

class PosShiftController extends Controller
{
    protected $shiftService;

    public function __construct(ShiftService $shiftService)
    {
        $this->shiftService = $shiftService;
    }

    public function index()
    {
        $shift = auth()->user()->currentShift();

        if (!$shift) {
            return view('pos.shift.none');
        }

        $expectedCash = Payment::where('shift_id', $shift->id)->where('method', 'cash')->sum('amount');
        $expectedInstapay = Payment::where('shift_id', $shift->id)->where('method', 'instapay')->sum('amount');
        $paymentsCount = Payment::where('shift_id', $shift->id)->count();
        $sessionsCount = Session::where('status', 'closed')
            ->whereHas('payments', fn($q) => $q->where('shift_id', $shift->id))
            ->distinct()
            ->count();

        return view('pos.shift.summary', compact('shift', 'expectedCash', 'expectedInstapay', 'paymentsCount', 'sessionsCount'));
    }

    public function open()
    {
        try {
            $this->shiftService->openShift(auth()->id());
            return redirect()->route('pos.dashboard')->with('success', 'تم فتح الشفت بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function close(Request $request)
    {
        $shift = auth()->user()->currentShift();

        if (!$shift) {
            return back()->with('error', 'لا يوجد شفت مفتوح لإغلاقه');
        }

        $request->validate([
            'counted_cash' => 'required|numeric|min:0',
            'close_note' => 'nullable|string',
        ]);

        try {
            $this->shiftService->closeShift($shift->id, $request->counted_cash, $request->close_note);
            return redirect()->route('pos.dashboard')->with('success', 'تم إغلاق الشفت بنجاح');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}
