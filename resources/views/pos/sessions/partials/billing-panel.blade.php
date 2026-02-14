<div class="card border-0 shadow-sm">
    <div class="card-header bg-light">
        <h6 class="mb-0">الحساب</h6>
    </div>
    <div class="card-body p-3">
        <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">الوقت: ({{ $billing['total_minutes'] }} دق)</span>
            <span>{{ number_format($billing['time_cost'], 2) }} ج.م</span>
        </div>

        @if($billing['member_discount'] > 0)
            <div class="d-flex justify-content-between mb-2 text-accent">
                <span>خصم عضوية:</span>
                <span>-{{ number_format($billing['member_discount'], 2) }} ج.م</span>
            </div>
        @endif

        <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">المنتجات المتبقية:</span>
            <span>{{ number_format($billing['products_cost'], 2) }} ج.م</span>
        </div>

        @if($billing['unpaid_guests_total'] > 0)
            <div class="d-flex justify-content-between mb-2 text-danger">
                <span>ضيوف (غير مدفوع):</span>
                <span>+{{ number_format($billing['unpaid_guests_total'], 2) }} ج.م</span>
            </div>
        @endif

        @if($billing['manual_discount'] > 0)
            <div class="d-flex justify-content-between mb-2 text-primary">
                <span>خصم يدوي:</span>
                <span>-{{ number_format($billing['manual_discount'], 2) }} ج.م</span>
            </div>
        @endif

        <hr>

        <div class="d-flex justify-content-between mb-2 fw-bold fs-5">
            <span>التقدير:</span>
            <span class="text-primary">{{ number_format($billing['net_total'], 2) }} ج.م</span>
        </div>

        <div class="d-flex justify-content-between mb-2 small text-success">
            <span>مدفوع مسبقاً:</span>
            <span>{{ number_format($billing['already_paid'], 2) }} ج.م</span>
        </div>

        <div class="d-flex justify-content-between mb-4 fw-bold border-top pt-2">
            <span>المتبقي:</span>
            <span class="fs-4">{{ number_format($billing['remaining'], 2) }} ج.م</span>
        </div>

        <div class="p-2 bg-light rounded text-center mb-4">
            <i class="bi bi-trophy text-secondary me-1"></i>
            نقاط تقديرية: <span class="fw-bold">~{{ $billing['estimated_points'] }}</span>
        </div>

        <div class="d-grid">
            <button class="btn btn-outline-primary btn-sm mb-2 pos-btn" data-bs-toggle="modal" data-bs-target="#manualDiscountModal">
                <i class="bi bi-plus-circle me-1"></i> خصم يدوي
            </button>
        </div>
    </div>
</div>
