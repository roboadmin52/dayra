@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>تقرير الإيرادات</h2>
    <button class="btn btn-outline-dark" onclick="window.print()"><i class="bi bi-printer"></i> طباعة</button>
</div>

<div class="card border-0 shadow-sm mb-4 d-print-none">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">من تاريخ</label>
                <input type="date" name="date_from" class="form-control" value="{{ $dateFrom }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small">إلى تاريخ</label>
                <input type="date" name="date_to" class="form-control" value="{{ $dateTo }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">عرض التقرير</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <small class="text-muted">إيراد الوقت</small>
            <h4 class="mb-0 text-primary">{{ number_format($data['time_revenue'], 2) }} ج.م</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <small class="text-muted">إيراد المنتجات</small>
            <h4 class="mb-0 text-primary">{{ number_format($data['products_revenue'], 2) }} ج.م</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <small class="text-muted">صافي الإيراد</small>
            <h4 class="mb-0 text-success fw-bold">{{ number_format($data['net_total'], 2) }} ج.م</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <small class="text-muted">الإجمالي (قبل الخصم)</small>
            <h4 class="mb-0 text-muted">{{ number_format($data['gross_total'], 2) }} ج.م</h4>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm p-4 h-100">
            <h5>توزيع طرق الدفع</h5>
            <div class="d-flex justify-content-between mt-3">
                <span>نقدي:</span>
                <span class="fw-bold">{{ number_format($data['cash_total'], 2) }} ج.م</span>
            </div>
            <div class="progress mt-1" style="height: 10px;">
                @php $cashP = $data['net_total'] > 0 ? ($data['cash_total'] / $data['net_total']) * 100 : 0; @endphp
                <div class="progress-bar bg-primary" style="width: {{ $cashP }}%"></div>
            </div>
            <div class="d-flex justify-content-between mt-4">
                <span>إنستاباي:</span>
                <span class="fw-bold">{{ number_format($data['instapay_total'], 2) }} ج.م</span>
            </div>
            <div class="progress mt-1" style="height: 10px;">
                @php $instaP = $data['net_total'] > 0 ? ($data['instapay_total'] / $data['net_total']) * 100 : 0; @endphp
                <div class="progress-bar bg-accent" style="width: {{ $instaP }}%"></div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold">التفصيل اليومي</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th>التاريخ</th>
                    <th>إيراد الوقت</th>
                    <th>إيراد المنتجات</th>
                    <th>الصافي</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['daily_breakdown'] as $day)
                    <tr>
                        <td>{{ $day->date }}</td>
                        <td>{{ number_format($day->time_revenue, 2) }}</td>
                        <td>{{ number_format($day->products_revenue, 2) }}</td>
                        <td class="fw-bold text-success">{{ number_format($day->net_revenue, 2) }} ج.م</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
