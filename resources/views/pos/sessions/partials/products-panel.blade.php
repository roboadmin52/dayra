<div class="card border-0 shadow-sm h-100">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h6 class="mb-0">المنتجات</h6>
        <a href="{{ route('pos.orders.create', $session->id) }}" class="btn btn-primary btn-sm" id="add-product-btn">
            <i class="bi bi-plus-lg"></i> إضافة (F3)
        </a>
    </div>
    <div class="card-body p-3">
        @forelse($session->orders as $order)
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <div>
                    <h6 class="mb-0">{{ $order->product->name }}</h6>
                    <small class="text-muted">{{ number_format($order->price_at_purchase, 2) }} ج.م</small>
                </div>
                <div class="text-end">
                    <div class="fw-bold">x{{ $order->qty }}</div>
                    @if($order->qty_remaining < $order->qty)
                        <small class="text-muted">متبقي: {{ $order->qty_remaining }}</small>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-5 text-muted">
                <i class="bi bi-cart-x display-4"></i>
                <p>لا يوجد طلبات بعد</p>
            </div>
        @endforelse
    </div>
</div>
