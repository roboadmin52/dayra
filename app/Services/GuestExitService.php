<?php

namespace App\Services;

use App\Models\Session;
use App\Models\SessionGuest;
use App\Models\Order;
use App\Models\OrderAllocation;
use App\Models\Payment;
use App\Services\AuditService;
use App\Services\BillingService;
use Illuminate\Support\Facades\DB;
use Exception;

class GuestExitService
{
    protected $billingService;

    public function __construct(BillingService $billingService)
    {
        $this->billingService = $billingService;
    }

    public function processExit(Session $session, SessionGuest $guest, array $allocations, array $paymentData, $staffId)
    {
        return DB::transaction(function () use ($session, $guest, $allocations, $paymentData, $staffId) {
            $guest = SessionGuest::lockForUpdate()->findOrFail($guest->id);

            if ($guest->left_at) {
                throw new Exception('هذا الضيف غادر بالفعل');
            }

            // 1. Allocate Products
            foreach ($allocations as $orderId => $qty) {
                if ($qty <= 0) continue;

                $order = Order::lockForUpdate()->findOrFail($orderId);
                if ($qty > $order->qty_remaining) {
                    throw new Exception("لا يمكن تخصيص أكثر من المتبقي لمنتج {$order->product->name}");
                }

                OrderAllocation::create([
                    'session_id' => $session->id,
                    'session_guest_id' => $guest->id,
                    'order_id' => $order->id,
                    'qty_allocated' => $qty,
                    'unit_price_snapshot' => $order->price_at_purchase,
                    'allocated_by_staff_id' => $staffId,
                    'allocated_at' => now(),
                ]);

                $order->decrement('qty_remaining', $qty);

                AuditService::log($staffId, 'product_allocated_to_guest', 'session_guest', $guest->id, [
                    'order_id' => $order->id,
                    'qty' => $qty
                ]);
            }

            // 2. Set Exit time
            $guest->update([
                'left_at' => now(),
                'closed_at' => now(),
                'closed_by_staff_id' => $staffId,
            ]);

            // 3. Calculate Guest Bill
            $bill = $this->billingService->calculateGuestBill($session, $guest);

            // 4. Update Guest with snapshots
            $guest->update([
                'time_cost' => $bill['time_net'],
                'products_cost' => $bill['products_cost'],
                'total' => $bill['total'],
            ]);

            // 5. Handle Payment
            if ($paymentData['is_paid']) {
                $staff = \App\Models\Staff::findOrFail($staffId);
                $shift = $staff->currentShift();

                if (!$shift) {
                    throw new Exception('لا يمكن قبول الدفع بدون شفت مفتوح');
                }

                Payment::create([
                    'session_id' => $session->id,
                    'session_guest_id' => $guest->id,
                    'shift_id' => $shift->id,
                    'method' => $paymentData['method'],
                    'amount' => $bill['total'],
                    'reference' => $paymentData['reference'] ?? null,
                    'received_by_staff_id' => $staffId,
                    'paid_at' => now(),
                ]);

                $guest->update(['is_paid' => true]);
            } else {
                if (empty($paymentData['unpaid_note'])) {
                    throw new Exception('يجب إدخال سبب عدم الدفع');
                }
                $guest->update([
                    'is_paid' => false,
                    'unpaid_note' => $paymentData['unpaid_note']
                ]);
                AuditService::log($staffId, 'guest_exit_unpaid', 'session_guest', $guest->id, [
                    'reason' => $paymentData['unpaid_note'],
                    'amount' => $bill['total']
                ]);
            }

            return $guest;
        });
    }
}
