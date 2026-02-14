@extends('layouts.pos')

@section('title', 'ملخص الشفت')

@section('pos_content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-dark text-white py-3">
                <h5 class="mb-0">ملخص الشفت الحالي</h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <p class="mb-1 text-muted">بداية الشفت:</p>
                        <h5>{{ $shift->opened_at->format('Y-m-d H:i') }}</h5>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1 text-muted">المدة الحالية:</p>
                        <h5>{{ $shift->opened_at->diffForHumans(null, true) }}</h5>
                    </div>
                </div>

                <div class="row g-3 mb-5">
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded text-center">
                            <small class="text-muted d-block mb-1">النقدي المتوقع</small>
                            <h4 class="mb-0">{{ number_format($expectedCash, 2) }}</h4>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded text-center">
                            <small class="text-muted d-block mb-1">إنستاباي المتوقع</small>
                            <h4 class="mb-0">{{ number_format($expectedInstapay, 2) }}</h4>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded text-center">
                            <small class="text-muted d-block mb-1">عدد المدفوعات</small>
                            <h4 class="mb-0">{{ $paymentsCount }}</h4>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded text-center">
                            <small class="text-muted d-block mb-1">الجلسات المغلقة</small>
                            <h4 class="mb-0">{{ $sessionsCount }}</h4>
                        </div>
                    </div>
                </div>

                <hr class="mb-5">

                <h5 class="mb-4">إغلاق الشفت</h5>
                <form action="{{ route('pos.shift.close') }}" method="POST">
                    @csrf
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">النقدي الفعلي في الدرج (ج.م) <span class="text-danger">*</span></label>
                            <input type="number" name="counted_cash" id="counted_cash" step="0.01" class="form-control form-control-lg" required>
                            <div id="diff-alert" class="mt-2 small d-none"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">ملاحظات الإغلاق</label>
                            <textarea name="close_note" class="form-control" rows="2"></textarea>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-danger btn-lg py-3 pos-btn">إغلاق الشفت وتأكيد المبالغ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const expectedCash = {{ $expectedCash }};
    const countedInput = document.getElementById('counted_cash');
    const diffAlert = document.getElementById('diff-alert');

    countedInput.addEventListener('input', function() {
        const counted = parseFloat(this.value) || 0;
        const diff = counted - expectedCash;

        diffAlert.classList.remove('d-none');
        if (diff === 0) {
            diffAlert.innerHTML = '<span class="text-success">المبلغ مطابق للمتوقع ✅</span>';
        } else {
            const color = diff > 0 ? 'text-success' : 'text-danger';
            const sign = diff > 0 ? '+' : '';
            diffAlert.innerHTML = `<span class="${color}">الفرق: ${sign}${diff.toFixed(2)} ج.م</span>`;
        }
    });
</script>
@endpush
