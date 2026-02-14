@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h2>إعدادات النظام</h2>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white">إعدادات برنامج الولاء والخصومات</div>
            <div class="card-body p-4">
                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small">نقاط لكل مبلغ (ج.م)</label>
                            <input type="number" name="points_per_amount" class="form-control" value="{{ $settings['points_per_amount'] }}" required>
                            <div class="form-text">مثال: 10 يعني نقطة لكل 10 جنيهات</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">قيمة النقطة عند الاستبدال (ج.م)</label>
                            <input type="number" step="0.01" name="amount_per_point_redeem" class="form-control" value="{{ $settings['amount_per_point_redeem'] }}" required>
                            <div class="form-text">مثال: 0.10 يعني 10 نقاط تساوي جنيه واحد</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">مدة صلاحية النقاط (شهور)</label>
                            <input type="number" name="points_expiry_months" class="form-control" value="{{ $settings['points_expiry_months'] }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">الحد الأدنى لاستبدال النقاط</label>
                            <input type="number" name="min_redeem_points" class="form-control" value="{{ $settings['min_redeem_points'] }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">عدد مرات عدم الحضور للحظر التلقائي</label>
                            <input type="number" name="auto_blacklist_no_show_count" class="form-control" value="{{ $settings['auto_blacklist_no_show_count'] }}" required>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="earning_enabled" id="earning_enabled" value="1" {{ $settings['earning_enabled'] === 'true' ? 'checked' : '' }}>
                            <label class="form-check-label" for="earning_enabled">تفعيل اكتساب النقاط عند الدفع</label>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="redemption_enabled" id="redemption_enabled" value="1" {{ $settings['redemption_enabled'] === 'true' ? 'checked' : '' }}>
                            <label class="form-check-label" for="redemption_enabled">تفعيل استبدال النقاط بخصومات</label>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg py-3">حفظ كافة الإعدادات</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-light">معلومات المكان</div>
            <div class="card-body">
                <p class="text-muted small">هذه الإعدادات ثابتة حالياً في ملفات التكوين. لتعديلها يرجى مراجعة ملف .env</p>
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item d-flex justify-content-between">
                        <span>اسم المكان:</span>
                        <span class="fw-bold">Dayra Space</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>المنطقة الزمنية:</span>
                        <span class="fw-bold">Africa/Cairo</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
