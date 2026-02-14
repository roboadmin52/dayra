@extends('layouts.pos')

@section('title', 'إغلاق الجلسة')

@section('pos_content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-dark text-white py-3">
                <h5 class="mb-0">ملخص الحساب للجلسة #{{ $session->id }} | {{ $session->customer->name }}</h5>
            </div>
            <form action="{{ route('pos.sessions.checkout.process', $session->id) }}" method="POST" id="checkout-form">
                @csrf
                <div class="card-body p-4">
                    <div class="row g-4">
                        <!-- Left side: Bill Breakdown -->
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-3 border-bottom pb-2">═══ ملخص الوقت ═══</h6>
                            <div class="mb-3 small">
                                <p class="mb-1">الوقت الفعلي: <strong>{{ floor($billing['total_minutes'] / 60) }} ساعة و {{ $billing['total_minutes'] % 60 }} دقيقة</strong></p>
                                <p class="mb-1">المحسوب: <strong>{{ $billing['billable_minutes'] }} دقيقة</strong></p>
                                <div class="mt-2 text-muted">
                                    @foreach($billing['time_breakdown'] ?? [] as $seg)
                                        <div>● {{ $seg['room'] }}: {{ $seg['minutes'] }} دق × {{ number_format($seg['rate'], 0) }}ج</div>
                                    @endforeach
                                </div>
                                <div class="d-flex justify-content-between mt-2">
                                    <span>تكلفة الوقت:</span>
                                    <span>{{ number_format($billing['time_cost'], 2) }} ج.م</span>
                                </div>
                                @if($billing['member_discount'] > 0)
                                    <div class="d-flex justify-content-between text-success">
                                        <span>خصم عضوية:</span>
                                        <span>-{{ number_format($billing['member_discount'], 2) }} ج.م</span>
                                    </div>
                                @endif
                            </div>

                            <h6 class="fw-bold mb-3 border-bottom pb-2">═══ المنتجات المتبقية ═══</h6>
                            <div class="mb-3 small">
                                @forelse($session->orders->where('qty_remaining', '>', 0) as $order)
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>{{ $order->product->name }} x{{ $order->qty_remaining }}</span>
                                        <span>{{ number_format($order->qty_remaining * $order->price_at_purchase, 2) }} ج.م</span>
                                    </div>
                                @empty
                                    <p class="text-muted">لا يوجد منتجات غير مخصصة</p>
                                @endforelse
                                <div class="d-flex justify-content-between fw-bold border-top pt-1 mt-1">
                                    <span>إجمالي المنتجات:</span>
                                    <span>{{ number_format($billing['products_cost'], 2) }} ج.م</span>
                                </div>
                            </div>

                            @if($session->guests->whereNotNull('left_at')->count() > 0)
                                <h6 class="fw-bold mb-3 border-bottom pb-2">═══ ضيوف سابقون ═══</h6>
                                <div class="mb-3 small">
                                    @foreach($session->guests->whereNotNull('left_at') as $guest)
                                        <div class="d-flex justify-content-between mb-1">
                                            <span>{{ $guest->label }} ({{ $guest->is_paid ? '✅ مدفوع' : '⚠️ غير مدفوع' }})</span>
                                            <span>{{ number_format($guest->total, 2) }} ج.م</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if($session->discountAdjustments->count() > 0)
                                <h6 class="fw-bold mb-3 border-bottom pb-2">═══ الخصومات ═══</h6>
                                <div class="mb-3 small text-primary">
                                    @foreach($session->discountAdjustments as $disc)
                                        <div class="d-flex justify-content-between">
                                            <span>{{ $disc->internal_note }}</span>
                                            <span>-{{ number_format($disc->computed_amount, 2) }} ج.م</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- Right side: Coupons, Points, Payment -->
                        <div class="col-md-6 bg-light p-4 rounded shadow-inner">
                            <div class="mb-4">
                                <label class="form-label fw-bold">═══ كود الخصم ═══</label>
                                <div class="input-group">
                                    <input type="text" name="coupon_code" id="coupon_code" class="form-control" placeholder="ادخل الكود هنا">
                                    <button type="button" class="btn btn-outline-primary" id="apply-coupon-btn">تطبيق</button>
                                </div>
                                <div id="coupon-message" class="small mt-1"></div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">═══ استبدال نقاط ═══</label>
                                <p class="small text-muted mb-2">رصيدك: {{ $session->customer->loyalty_points }} نقطة (≈ {{ number_format($session->customer->loyalty_points * 0.1, 2) }} ج.م)</p>
                                <div class="input-group">
                                    <input type="number" name="points_to_redeem" id="points_to_redeem" class="form-control" min="0" max="{{ $session->customer->loyalty_points }}" step="10">
                                    <button type="button" class="btn btn-outline-primary" id="apply-points-btn">تطبيق</button>
                                </div>
                            </div>

                            <div class="bg-white p-3 rounded mb-4 shadow-sm border-start border-primary border-4">
                                <div class="d-flex justify-content-between mb-2 text-muted">
                                    <span>الإجمالي المستحق:</span>
                                    <span><span id="display-net-total">{{ number_format($billing['net_total'], 2) }}</span> ج.م</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2 text-success">
                                    <span>مدفوع سابقاً:</span>
                                    <span>{{ number_format($billing['already_paid'], 2) }} ج.م</span>
                                </div>
                                <div class="d-flex justify-content-between fw-bold fs-3 text-primary border-top pt-2">
                                    <span>المطلوب الآن:</span>
                                    <span><span id="display-remaining">{{ number_format($billing['remaining'], 2) }}</span> ج.م</span>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">طريقة الدفع</label>
                                <div class="d-flex gap-3 mb-3">
                                    <div class="form-check card-select p-3 border rounded text-center flex-fill">
                                        <input class="form-check-input d-none" type="radio" name="method" id="pay_cash" value="cash" checked>
                                        <label class="form-check-label w-100" for="pay_cash">
                                            <i class="bi bi-cash fs-3 d-block mb-1"></i>
                                            نقدي
                                        </label>
                                    </div>
                                    <div class="form-check card-select p-3 border rounded text-center flex-fill">
                                        <input class="form-check-input d-none" type="radio" name="method" id="pay_instapay" value="instapay">
                                        <label class="form-check-label w-100" for="pay_instapay">
                                            <i class="bi bi-phone fs-3 d-block mb-1"></i>
                                            إنستاباي
                                        </label>
                                    </div>
                                </div>
                                <div class="mb-3 d-none" id="instapay_ref">
                                    <label class="form-label small">مرجع إنستاباي</label>
                                    <input type="text" name="reference" class="form-control" placeholder="رقم المعاملة">
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#manualDiscountModal">
                                    <i class="bi bi-plus-circle"></i> خصم يدوي
                                </button>
                                <button type="submit" class="btn btn-primary btn-lg py-3 pos-btn" onclick="return confirm('هل أنت متأكد من إغلاق الجلسة؟')">
                                    <i class="bi bi-check2-circle"></i> تأكيد الدفع وإغلاق
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .card-select:has(input:checked) {
        border-color: var(--primary) !important;
        background-color: rgba(242, 91, 76, 0.05);
        color: var(--primary);
        font-weight: bold;
    }
</style>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('input[name="method"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.getElementById('instapay_ref').classList.toggle('d-none', this.value !== 'instapay');
        });
    });

    document.getElementById('apply-coupon-btn').addEventListener('click', function() {
        const code = document.getElementById('coupon_code').value;
        if (!code) return;

        fetch('{{ route("pos.sessions.checkout.validate-coupon", $session->id) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ code: code })
        })
        .then(res => res.json())
        .then(data => {
            const msg = document.getElementById('coupon-message');
            if (data.success) {
                msg.innerHTML = `<span class="text-success">${data.message}: -${data.discount} ج.م</span>`;
                // For a real app, we'd update all totals here via JS or reload the page context
                // For now, let's just show the message and let the backend handle it on submit
            } else {
                msg.innerHTML = `<span class="text-danger">${data.message}</span>`;
            }
        });
    });
</script>
@endpush
