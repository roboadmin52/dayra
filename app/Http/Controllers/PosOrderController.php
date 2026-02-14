<?php

namespace App\Http\Controllers;

use App\Models\Session;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Services\OrderService;
use Illuminate\Http\Request;

class PosOrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function create(Session $session)
    {
        $categories = ProductCategory::active()->with(['products' => fn($q) => $q->active()->orderBy('sort_order')])->orderBy('sort_order')->get();
        return view('pos.sessions.add-products', compact('session', 'categories'));
    }

    public function store(Request $request, Session $session)
    {
        $request->validate([
            'products' => 'required|array',
            'products.*.id' => 'required|exists:products,id',
            'products.*.qty' => 'required|integer|min:1',
        ]);

        try {
            foreach ($request->products as $item) {
                $this->orderService->addToSession($session->id, $item['id'], $item['qty'], auth()->id());
            }
            return redirect()->route('pos.sessions.show', $session->id)->with('success', 'تمت إضافة المنتجات للجلسة');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
