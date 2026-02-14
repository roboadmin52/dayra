<div class="col-md-4">
    <div class="card h-100 {{ $product->stock <= 0 ? 'opacity-50' : '' }}">
        <div class="card-body p-3 text-center">
            <h6 class="mb-1">{{ $product->name }}</h6>
            <p class="text-primary fw-bold mb-2">{{ number_format($product->price, 2) }} ج.م</p>

            @if($product->stock <= 0)
                <span class="badge bg-danger mb-2">نفذ</span>
            @elseif($product->stock <= $product->low_stock_threshold)
                <span class="badge bg-warning text-dark mb-2">متبقي {{ $product->stock }} فقط</span>
            @else
                <small class="text-muted d-block mb-2">المخزون: {{ $product->stock }}</small>
            @endif

            <button class="btn btn-outline-primary btn-sm w-100"
                    onclick="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, 1)"
                    {{ $product->stock <= 0 ? 'disabled' : '' }}>
                إضافة للسلة
            </button>
        </div>
    </div>
</div>
