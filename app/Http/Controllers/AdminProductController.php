<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductWaste;
use App\Services\AuditService;
use Illuminate\Http\Request;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::withTrashed()->with('category')->orderBy('sort_order');
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        $products = $query->get();
        $categories = ProductCategory::active()->get();
        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = ProductCategory::active()->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:product_categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'low_stock_threshold' => 'required|integer|min:0',
            'sort_order' => 'required|integer',
        ]);

        $data['is_active'] = $request->has('is_active');
        $product = Product::create($data);
        AuditService::log(auth()->id(), 'product_created', 'product', $product->id, $data);

        return redirect()->route('admin.products.index')->with('success', 'تم إضافة المنتج بنجاح');
    }

    public function edit(Product $product)
    {
        $categories = ProductCategory::active()->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:product_categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'low_stock_threshold' => 'required|integer|min:0',
            'sort_order' => 'required|integer',
        ]);

        $data['is_active'] = $request->has('is_active');
        $oldPrice = $product->price;
        $product->update($data);

        if ($oldPrice != $product->price) {
            AuditService::log(auth()->id(), 'product_price_changed', 'product', $product->id, ['old' => $oldPrice, 'new' => $product->price]);
        }

        return redirect()->route('admin.products.index')->with('success', 'تم تحديث المنتج بنجاح');
    }

    public function adjustStock(Request $request, Product $product)
    {
        $request->validate([
            'amount' => 'required|integer',
            'reason' => 'required|string|min:3',
        ]);

        $oldStock = $product->stock;
        $product->increment('stock', $request->amount);

        AuditService::log(auth()->id(), 'product_stock_adjusted', 'product', $product->id, [
            'old' => $oldStock,
            'new' => $product->stock,
            'adjustment' => $request->amount,
            'reason' => $request->reason
        ]);

        return back()->with('success', 'تم تعديل المخزون بنجاح');
    }

    public function recordWaste(Request $request, Product $product)
    {
        $request->validate([
            'qty' => 'required|integer|min:1|max:' . $product->stock,
            'reason' => 'required|string|min:3',
        ]);

        ProductWaste::create([
            'product_id' => $product->id,
            'qty' => $request->qty,
            'reason' => $request->reason,
            'recorded_by_staff_id' => auth()->id(),
        ]);

        $product->decrement('stock', $request->qty);

        AuditService::log(auth()->id(), 'product_waste_recorded', 'product', $product->id, [
            'qty' => $request->qty,
            'reason' => $request->reason
        ]);

        return back()->with('success', 'تم تسجيل الهالك بنجاح');
    }
}
