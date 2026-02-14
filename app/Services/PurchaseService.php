<?php

namespace App\Services;

use App\Models\Purchase;
use App\Models\Product;
use App\Services\AuditService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Exception;

class PurchaseService
{
    public function create(array $data, $staffId)
    {
        return DB::transaction(function () use ($data, $staffId) {
            // 1. Create purchase record
            $purchase = Purchase::create([
                'expense_category_id' => $data['expense_category_id'],
                'product_id' => $data['product_id'] ?? null,
                'description' => $data['description'],
                'amount' => $data['amount'],
                'qty' => $data['qty'] ?? null,
                'unit_cost' => $data['unit_cost'] ?? null,
                'payment_method' => $data['payment_method'],
                'supplier_name' => $data['supplier_name'] ?? null,
                'purchase_date' => $data['purchase_date'],
                'notes' => $data['notes'] ?? null,
                'added_by_staff_id' => $staffId,
            ]);

            // 2. Handle product restock
            if (!empty($data['product_id']) && !empty($data['qty'])) {
                $product = Product::lockForUpdate()->findOrFail($data['product_id']);
                $product->increment('stock', $data['qty']);

                AuditService::log($staffId, 'product_restocked', 'product', $product->id, [
                    'qty' => $data['qty'],
                    'purchase_id' => $purchase->id,
                    'new_stock' => $product->stock
                ]);
            }

            // 3. Handle Receipt Upload (simplified, logic would move to controller usually)
            if (isset($data['receipt_image'])) {
                $file = $data['receipt_image'];
                $path = $file->storeAs('private/receipts', "purchase_{$purchase->id}." . $file->getClientOriginalExtension());
                $purchase->update(['receipt_image_path' => $path]);
            }

            AuditService::log($staffId, 'purchase_created', 'purchase', $purchase->id, [
                'amount' => $data['amount'],
                'category' => $data['expense_category_id']
            ]);

            return $purchase;
        });
    }

    public function delete(Purchase $purchase, $staffId)
    {
        return DB::transaction(function () use ($purchase, $staffId) {
            // If it was a restock, decrement stock
            if ($purchase->product_id && $purchase->qty) {
                $product = Product::lockForUpdate()->find($purchase->product_id);
                if ($product) {
                    $product->decrement('stock', $purchase->qty);
                }
            }

            // Delete receipt if exists
            if ($purchase->receipt_image_path) {
                Storage::delete($purchase->receipt_image_path);
            }

            $purchaseId = $purchase->id;
            $purchase->delete();

            AuditService::log($staffId, 'purchase_deleted', 'purchase', $purchaseId);
        });
    }
}
