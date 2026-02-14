<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Booking;
use App\Models\Session;
use App\Services\CustomerService;
use Illuminate\Http\Request;

class PosCustomerController extends Controller
{
    protected $customerService;

    public function __construct(CustomerService $customerService)
    {
        $this->customerService = $customerService;
    }

    public function search(Request $request)
    {
        $query = $request->input('query');

        if (empty($query)) {
            return redirect()->route('pos.dashboard');
        }

        // Phone search (starts with 01, 11 digits)
        if (preg_match('/^01[0125][0-9]{8}$/', $query)) {
            $customer = $this->customerService->findByPhone($query);
        }
        // Code search (6 digits)
        elseif (preg_match('/^[0-9]{6}$/', $query)) {
            $customer = $this->customerService->findByCustomerCode($query);
        }
        // Try QR Key
        else {
            $customer = $this->customerService->findByQrKey($query);
        }

        // Fallback: search by name
        if (!$customer) {
            $customer = Customer::where('name', 'like', "%{$query}%")->first();
        }

        if ($customer) {
            return redirect()->route('pos.customers.card', $customer->id);
        }

        // Not found: redirect to dashboard with search query to show quick-create
        return redirect()->route('pos.dashboard')->with('search_query', $query)->with('not_found', true);
    }

    public function card(Customer $customer)
    {
        $customer->load(['sessions' => fn($q) => $q->where('status', 'open')->with('segments.room')]);

        $openSession = $customer->sessions->first();

        $todayBooking = Booking::with('room')
            ->where('customer_id', $customer->id)
            ->whereDate('start_time', now()->toDateString())
            ->whereIn('status', ['pending', 'confirmed'])
            ->first();

        return view('pos.customers.card', compact('customer', 'openSession', 'todayBooking'));
    }

    public function quickCreate(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|regex:/^01[0125][0-9]{8}$/|unique:customers,phone',
            'email' => 'nullable|email',
        ]);

        $customer = $this->customerService->findOrCreate(
            $request->phone,
            $request->name,
            $request->email
        );

        return redirect()->route('pos.customers.card', $customer->id)->with('success', 'تم إنشاء العميل بنجاح');
    }
}
