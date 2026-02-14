@extends('layouts.app')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.rooms.index') }}" class="text-decoration-none">← العودة للقائمة</a>
    <h2 class="mt-2">{{ isset($room) ? 'تعديل غرفة' : 'إضافة غرفة جديدة' }}</h2>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ isset($room) ? route('admin.rooms.update', $room->id) : route('admin.rooms.store') }}" method="POST">
            @csrf
            @if(isset($room)) @method('PUT') @endif

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">اسم الغرفة</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $room->name ?? '') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">السعر لكل ساعة (ج.م)</label>
                    <input type="number" name="price_per_hour" class="form-control" value="{{ old('price_per_hour', $room->price_per_hour ?? '') }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label">الوصف</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description', $room->description ?? '') }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">السعة المرنة</label>
                    <input type="number" name="capacity_soft" class="form-control" value="{{ old('capacity_soft', $room->capacity_soft ?? '') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">السعة القصوى</label>
                    <input type="number" name="capacity_hard" class="form-control" value="{{ old('capacity_hard', $room->capacity_hard ?? '') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">مدة الحجز الافتراضية (دقيقة)</label>
                    <input type="number" name="default_booking_duration_minutes" class="form-control" value="{{ old('default_booking_duration_minutes', $room->default_booking_duration_minutes ?? 120) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">الحالة</label>
                    <select name="status" class="form-select">
                        <option value="active" {{ old('status', $room->status ?? '') == 'active' ? 'selected' : '' }}>نشط</option>
                        <option value="maintenance" {{ old('status', $room->status ?? '') == 'maintenance' ? 'selected' : '' }}>صيانة</option>
                        <option value="inactive" {{ old('status', $room->status ?? '') == 'inactive' ? 'selected' : '' }}>غير نشط</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">حالة النظافة</label>
                    <select name="cleaning_status" class="form-select">
                        <option value="ready" {{ old('cleaning_status', $room->cleaning_status ?? '') == 'ready' ? 'selected' : '' }}>جاهزة</option>
                        <option value="needs_cleaning" {{ old('cleaning_status', $room->cleaning_status ?? '') == 'needs_cleaning' ? 'selected' : '' }}>تحتاج تنظيف</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">ترتيب العرض</label>
                    <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $room->sort_order ?? 0) }}" required>
                </div>
                <div class="col-12">
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $room->is_active ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">الغرفة فعالة وتظهر في قائمة الحجز</label>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="submit" class="btn btn-primary px-5">{{ isset($room) ? 'تحديث' : 'إنشاء' }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
