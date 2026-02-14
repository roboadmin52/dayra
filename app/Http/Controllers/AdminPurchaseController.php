<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\ExpenseCategory;
use App\Models\Product;
use App\Services\PurchaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPurchaseController extends Controller
{
    protected $purchaseService;

    public function __construct(PurchaseService $purchaseService)
    {
        $this->purchaseService = $purchaseService;
    }

    public function index(Request $request)
    {
        $query = Purchase::with(['expenseCategory', 'product', 'addedByStaff'])->orderBy('purchase_date', 'desc');

        if ($request->filled('date_from')) $query->whereDate('purchase_date', '>=', $request->date_from);
        if ($request->filled('date_to')) $query->whereDate('purchase_date', '<=', $request->date_to);
        if ($request->filled('category_id')) $query->where('expense_category_id', $request->category_id);
        if ($request->filled('payment_method')) $query->where('payment_method', $request->payment_method);

        $purchases = $query->paginate(20);
        $categories = ExpenseCategory::all();

        return view('admin.purchases.index', compact('purchases', 'categories'));
    }

    public function create()
    {
        $categories = ExpenseCategory::all();
        $products = Product::active()->get();
        return view('admin.purchases.create', compact('categories', 'products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'expense_category_id' => 'required|exists:expense_categories,id',
            'product_id' => 'nullable|exists:products,id',
            'description' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'qty' => 'nullable|integer|min:1',
            'unit_cost' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:cash,instapay,bank_transfer,other',
            'supplier_name' => 'nullable|string',
            'purchase_date' => 'required|date',
            'notes' => 'nullable|string',
            'receipt_image' => 'nullable|image|max:2048',
        ]);

        try {
            $this->purchaseService->create($data, auth()->id());
            return redirect()->route('admin.purchases.index')->with('success', 'تم تسجيل المشتريات بنجاح');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Purchase $purchase)
    {
        return view('admin.purchases.show', compact('purchase'));
    }

    public function destroy(Purchase $purchase)
    {
        try {
            $this->purchaseService->delete($purchase, auth()->id());
            return back()->with('success', 'تم حذف السجل وتعديل المخزون');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function viewReceipt(Purchase $purchase)
    {
        if (!$purchase->receipt_image_path) abort(404);
        return Storage::response($purchase->receipt_image_path);
    }
}
