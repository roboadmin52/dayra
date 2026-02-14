<?php

namespace App\Http\Controllers;

use App\Models\Session;
use App\Services\DiscountService;
use Illuminate\Http\Request;

class PosDiscountController extends Controller
{
    protected $discountService;

    public function __construct(DiscountService $discountService)
    {
        $this->discountService = $discountService;
    }

    public function store(Request $request, Session $session)
    {
        $data = $request->validate([
            'session_guest_id' => 'nullable|exists:session_guests,id',
            'scope' => 'required|in:time,products,total',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0.01',
            'internal_note' => 'required|string|min:5',
            'pin' => 'required|string',
        ]);

        $data['session_id'] = $session->id;

        try {
            $this->discountService->applyDiscount($data, auth()->id());
            return back()->with('success', 'تم تطبيق الخصم بنجاح');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}
