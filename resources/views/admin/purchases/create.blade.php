@extends('layouts.app')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.purchases.index') }}" class="text-decoration-none">← العودة للقائمة</a>
    <h2 class="mt-2">تسجيل عملية شراء جديدة</h2>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.purchases.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label small">التصنيف <span class="text-danger">*</span></label>
                    <select name="expense_category_id" class="form-select" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small">تاريخ الشراء <span class="text-danger">*</span></label>
                    <input type="date" name="purchase_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="col-12">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="is_restock" name="is_restock" value="1">
                        <label class="form-check-label fw-bold" for="is_restock">هذه العملية هي إعادة تخزين لمنتج</label>
                    </div>
                </div>

                <div id="restock_fields" class="col-12 d-none">
                    <div class="row g-3 p-3 bg-light rounded border mb-3">
                        <div class="col-md-4">
                            <label class="form-label small">المنتج</label>
                            <select name="product_id" class="form-select">
                                <option value="">اختر المنتج...</option>
                                @foreach($products as $p)
                                    <option value="{{ $p->id }}" data-price="{{ $p->price }}">{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">الكمية</label>
                            <input type="number" name="qty" id="qty" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">تكلفة الوحدة (ج.م)</label>
                            <input type="number" step="0.01" name="unit_cost" id="unit_cost" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label small">الوصف / البيان <span class="text-danger">*</span></label>
                    <input type="text" name="description" class="form-control" required placeholder="مثال: فاتورة كهرباء شهر يناير">
                </div>

                <div class="col-md-4">
                    <label class="form-label small">المبلغ الإجمالي (ج.م) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="amount" id="total_amount" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small">طريقة الدفع <span class="text-danger">*</span></label>
                    <select name="payment_method" class="form-select" required>
                        <option value="cash">نقدي</option>
                        <option value="instapay">إنستاباي</option>
                        <option value="bank_transfer">تحويل بنكي</option>
                        <option value="other">أخرى</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small">اسم المورد</label>
                    <input type="text" name="supplier_name" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label small">صورة الإيصال (اختياري)</label>
                    <input type="file" name="receipt_image" class="form-control" accept="image/*">
                </div>
                <div class="col-md-6">
                    <label class="form-label small">ملاحظات إضافية</label>
                    <input type="text" name="notes" class="form-control">
                </div>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg py-3">حفظ وتسجيل العملية</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const isRestock = document.getElementById('is_restock');
    const restockFields = document.getElementById('restock_fields');
    const qty = document.getElementById('qty');
    const unitCost = document.getElementById('unit_cost');
    const totalAmount = document.getElementById('total_amount');

    isRestock.addEventListener('change', function() {
        restockFields.classList.toggle('d-none', !this.checked);
    });

    function calcTotal() {
        if (isRestock.checked && qty.value && unitCost.value) {
            totalAmount.value = (parseFloat(qty.value) * parseFloat(unitCost.value)).toFixed(2);
        }
    }

    qty.addEventListener('input', calcTotal);
    unitCost.addEventListener('input', calcTotal);
</script>
@endpush
