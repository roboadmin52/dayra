<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Order;
use App\Models\Session;
use App\Services\AuditService;
use Illuminate\Support\Facades\DB;
use Exception;

class OrderService
{
    public function addToSession($sessionId, $productId, $qty, $staffId)
    {
        return DB::transaction(function () use ($sessionId, $productId, $qty, $staffId) {
            $product = Product::lockForUpdate()->findOrFail($productId);
            $session = Session::findOrFail($sessionId);

            if ($product->stock < $qty) {
                throw new Exception("المنتج غير متوفر بالكمية المطلوبة (المتوفر: {$product->stock})");
            }

            // Deduct stock
            $product->decrement('stock', $qty);

            // Create Order
            $order = Order::create([
                'session_id' => $sessionId,
                'product_id' => $productId,
                'qty' => $qty,
                'qty_remaining' => $qty,
                'price_at_purchase' => $product->price,
                'added_by_staff_id' => $staffId,
            ]);

            AuditService::log($staffId, 'product_added_to_session', 'session', $sessionId, [
                'product_id' => $productId,
                'qty' => $qty,
                'price' => $product->price
            ]);

            return $order;
        });
    }
}
