@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>المشتريات والمصروفات</h2>
    <a href="{{ route('admin.purchases.create') }}" class="btn btn-primary">تسجيل عملية شراء</a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">التصنيف</label>
                <select name="category_id" class="form-select">
                    <option value="">الكل</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">طريقة الدفع</label>
                <select name="payment_method" class="form-select">
                    <option value="">الكل</option>
                    <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>نقدي</option>
                    <option value="instapay" {{ request('payment_method') == 'instapay' ? 'selected' : '' }}>إنستاباي</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">من تاريخ</label>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small">إلى تاريخ</label>
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-dark w-100">تصفية</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th>التاريخ</th>
                    <th>التصنيف</th>
                    <th>الوصف</th>
                    <th>المبلغ</th>
                    <th>الطريقة</th>
                    <th>المورد</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($purchases as $purchase)
                    <tr>
                        <td>{{ $purchase->purchase_date->format('Y-m-d') }}</td>
                        <td><span class="badge bg-secondary">{{ $purchase->expenseCategory->name }}</span></td>
                        <td>
                            {{ $purchase->description }}
                            @if($purchase->product_id)
                                <br><small class="text-primary">(إعادة تخزين: {{ $purchase->product->name }} x{{ $purchase->qty }})</small>
                            @endif
                        </td>
                        <td class="fw-bold">{{ number_format($purchase->amount, 2) }} ج.م</td>
                        <td>{{ $purchase->payment_method }}</td>
                        <td>{{ $purchase->supplier_name ?? '---' }}</td>
                        <td>
                            <div class="btn-group">
                                @if($purchase->receipt_image_path)
                                    <a href="{{ route('admin.purchases.receipt', $purchase->id) }}" target="_blank" class="btn btn-sm btn-outline-info"><i class="bi bi-file-earmark-image"></i></a>
                                @endif
                                <form action="{{ route('admin.purchases.destroy', $purchase->id) }}" method="POST" onsubmit="return confirm('حذف هذا السجل؟ سيتم خصم الكمية من المخزون إذا كانت إعادة تخزين.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-light fw-bold">
                <tr>
                    <td colspan="3" class="text-end">الإجمالي:</td>
                    <td colspan="4">{{ number_format($purchases->sum('amount'), 2) }} ج.م</td>
                </tr>
            </tfoot>
        </table>
    </div>
    <div class="card-footer bg-white">
        {{ $purchases->appends(request()->query())->links() }}
    </div>
</div>
@endsection
