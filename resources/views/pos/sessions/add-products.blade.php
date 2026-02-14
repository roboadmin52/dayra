@extends('layouts.pos')

@section('title', 'إضافة منتجات')

@section('pos_content')
<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white">
                <ul class="nav nav-pills card-header-pills" id="pills-tab" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#cat-all">الكل</button>
                    </li>
                    @foreach($categories as $cat)
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#cat-{{ $cat->id }}">{{ $cat->name }}</button>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="cat-all">
                        <div class="row g-3">
                            @foreach($categories as $cat)
                                @foreach($cat->products as $product)
                                    @include('pos.sessions.partials.product-card', ['product' => $product])
                                @endforeach
                            @endforeach
                        </div>
                    </div>
                    @foreach($categories as $cat)
                        <div class="tab-pane fade" id="cat-{{ $cat->id }}">
                            <div class="row g-3">
                                @foreach($cat->products as $product)
                                    @include('pos.sessions.partials.product-card', ['product' => $product])
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm sticky-top" style="top: 80px;">
            <div class="card-header bg-primary text-white">سلة الطلبات</div>
            <div class="card-body">
                <div id="cart-items" class="mb-4">
                    <p class="text-center text-muted py-5 cart-empty-msg">السلة فارغة</p>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-4 fw-bold fs-5">
                    <span>الإجمالي:</span>
                    <span id="cart-total">0.00</span> <span>ج.م</span>
                </div>
                <form id="cart-form" action="{{ route('pos.orders.store', $session->id) }}" method="POST">
                    @csrf
                    <div id="hidden-inputs"></div>
                    <button type="submit" class="btn btn-primary btn-lg w-100 py-3 pos-btn" id="confirm-order-btn" disabled>
                        تأكيد الإضافة للجلسة
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const cart = {};
    const cartItemsContainer = document.getElementById('cart-items');
    const cartTotalElement = document.getElementById('cart-total');
    const confirmBtn = document.getElementById('confirm-order-btn');
    const hiddenInputs = document.getElementById('hidden-inputs');

    function updateCartUI() {
        cartItemsContainer.innerHTML = '';
        hiddenInputs.innerHTML = '';
        let total = 0;
        let count = 0;

        for (const id in cart) {
            const item = cart[id];
            total += item.price * item.qty;
            count += item.qty;

            const div = document.createElement('div');
            div.className = 'd-flex justify-content-between align-items-center mb-2 pb-2 border-bottom';
            div.innerHTML = `
                <div>
                    <h6 class="mb-0 small">${item.name}</h6>
                    <small class="text-muted">${item.price} ج.م</small>
                </div>
                <div class="d-flex align-items-center">
                    <button class="btn btn-sm btn-outline-secondary px-2" onclick="addToCart(${id}, '${item.name}', ${item.price}, -1)">-</button>
                    <span class="mx-2 fw-bold">${item.qty}</span>
                    <button class="btn btn-sm btn-outline-secondary px-2" onclick="addToCart(${id}, '${item.name}', ${item.price}, 1)">+</button>
                </div>
            `;
            cartItemsContainer.appendChild(div);

            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = `products[${id}][id]`;
            idInput.value = id;
            hiddenInputs.appendChild(idInput);

            const qtyInput = document.createElement('input');
            qtyInput.type = 'hidden';
            qtyInput.name = `products[${id}][qty]`;
            qtyInput.value = item.qty;
            hiddenInputs.appendChild(qtyInput);
        }

        if (count === 0) {
            cartItemsContainer.innerHTML = '<p class="text-center text-muted py-5">السلة فارغة</p>';
            confirmBtn.disabled = true;
        } else {
            confirmBtn.disabled = false;
        }

        cartTotalElement.innerText = total.toFixed(2);
    }

    window.addToCart = function(id, name, price, delta) {
        if (!cart[id]) {
            if (delta <= 0) return;
            cart[id] = { id, name, price, qty: 0 };
        }

        cart[id].qty += delta;
        if (cart[id].qty <= 0) {
            delete cart[id];
        }
        updateCartUI();
    };
</script>
@endpush
