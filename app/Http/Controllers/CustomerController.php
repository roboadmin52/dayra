<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Services\LoyaltyService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function show(Customer $customer, Request $request)
    {
        $view = 'shared.customer-profile';
        $layout = $request->is('admin/*') ? 'layouts.app' : 'layouts.app'; // Will update POS layout later

        $customer->load([
            'bookings' => fn($q) => $q->orderBy('start_time', 'desc'),
            'sessions' => fn($q) => $q->orderBy('opened_at', 'desc'),
            'loyaltyTransactions' => fn($q) => $q->orderBy('created_at', 'desc'),
            'couponUsages.couponCode'
        ]);

        return view($view, compact('customer', 'layout'));
    }

    public function updateNotes(Request $request, Customer $customer)
    {
        $request->validate(['notes' => 'nullable|string']);
        $customer->update(['notes' => $request->notes]);
        return response()->json(['success' => true, 'message' => 'تم تحديث الملاحظات بنجاح']);
    }

    public function toggleMembership(Customer $customer)
    {
        $customer->update(['is_member' => !$customer->is_member]);
        return response()->json([
            'success' => true,
            'is_member' => $customer->is_member,
            'message' => $customer->is_member ? 'تم تفعيل العضوية' : 'تم إلغاء العضوية'
        ]);
    }

    public function adjustPoints(Request $request, Customer $customer, LoyaltyService $loyaltyService)
    {
        $request->validate([
            'type' => 'required|in:adjusted_add,adjusted_deduct',
            'points' => 'required|integer|min:1',
            'reason' => 'required|string|min:3',
        ]);

        try {
            $loyaltyService->adjustPoints($customer, $request->type, $request->points, $request->reason, auth()->id());
            return back()->with('success', 'تم تعديل النقاط بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
