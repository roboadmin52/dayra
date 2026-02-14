@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>تقرير الأرباح والخسائر (P&L)</h2>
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
                <button type="submit" class="btn btn-primary w-100">تحديث</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm overflow-hidden">
    <div class="card-body p-5">
        <h4 class="mb-4 text-center border-bottom pb-3">بيان الأرباح والخسائر للفترة من {{ $dateFrom }} إلى {{ $dateTo }}</h4>

        <table class="table table-borderless fs-5">
            <tr class="fw-bold text-dark bg-light">
                <td colspan="2">الإيرادات</td>
            </tr>
            <tr>
                <td class="ps-4">إيراد الوقت</td>
                <td class="text-end">{{ number_format($data['revenue']['time_revenue'], 2) }}</td>
            </tr>
            <tr>
                <td class="ps-4">إيراد المنتجات</td>
                <td class="text-end border-bottom">{{ number_format($data['revenue']['products_revenue'], 2) }}</td>
            </tr>
            <tr class="fw-bold">
                <td>إجمالي الإيرادات</td>
                <td class="text-end">{{ number_format($data['revenue']['net_total'], 2) }}</td>
            </tr>

            <tr><td colspan="2">&nbsp;</td></tr>

            <tr class="fw-bold text-dark bg-light">
                <td colspan="2">تكلفة المبيعات</td>
            </tr>
            <tr>
                <td class="ps-4">تكلفة المنتجات (COGS)</td>
                <td class="text-end border-bottom text-danger">({{ number_format($data['cogs'], 2) }})</td>
            </tr>
            <tr class="fw-bold">
                <td>مجمل الربح</td>
                <td class="text-end text-success">{{ number_format($data['revenue']['net_total'] - $data['cogs'], 2) }}</td>
            </tr>

            <tr><td colspan="2">&nbsp;</td></tr>

            <tr class="fw-bold text-dark bg-light">
                <td colspan="2">المصروفات التشغيلية</td>
            </tr>
            @foreach($data['operating_expenses'] as $catId => $purchases)
                <tr>
                    <td class="ps-4">{{ $purchases->first()->expenseCategory->name }}</td>
                    <td class="text-end text-danger">({{ number_format($purchases->sum('amount'), 2) }})</td>
                </tr>
            @endforeach
            <tr class="fw-bold border-top">
                <td>إجمالي المصروفات</td>
                <td class="text-end text-danger">({{ number_format($data['total_expenses'], 2) }})</td>
            </tr>

            <tr><td colspan="2">&nbsp;</td></tr>

            <tr class="fw-bold fs-3 border-top border-dark border-3">
                <td>صافي الربح / (الخسارة)</td>
                <td class="text-end {{ $data['net_profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                    {{ number_format($data['net_profit'], 2) }} ج.م
                </td>
            </tr>
        </table>
    </div>
</div>
@endsection
