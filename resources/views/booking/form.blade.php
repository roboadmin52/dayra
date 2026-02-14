@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white py-3">
                <h4 class="mb-0">طلب حجز جديد</h4>
            </div>
            <div class="card-body p-4">
                @if(session('alternatives'))
                <div class="alert alert-warning">
                    <h5>البدائل المتاحة:</h5>
                    <ul class="mb-0">
                        @foreach(session('alternatives') as $alt)
                        <li>
                            <strong>{{ $alt['room_name'] }}</strong>:
                            {{ \Carbon\Carbon::parse($alt['start_time'])->format('H:i') }} -
                            {{ \Carbon\Carbon::parse($alt['end_time'])->format('H:i') }}
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('booking.store') }}" method="POST">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">الاسم الكامل <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">رقم الموبايل <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" placeholder="01XXXXXXXXX" value="{{ old('phone') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">البريد الإلكتروني (اختياري)</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">الغرفة <span class="text-danger">*</span></label>
                            <select name="room_id" class="form-select" required>
                                <option value="">اختر الغرفة...</option>
                                @foreach($rooms as $r)
                                <option value="{{ $r->id }}" {{ (old('room_id') == $r->id || (isset($room) && $room->id == $r->id)) ? 'selected' : '' }}>
                                    {{ $r->name }} ({{ $r->price_per_hour }} ج.م/ساعة)
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">عدد الأفراد <span class="text-danger">*</span></label>
                            <input type="number" name="party_size" class="form-control" min="1" value="{{ old('party_size', 1) }}" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">التاريخ <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control" min="{{ date('Y-m-d') }}" value="{{ old('date', date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">وقت البداية <span class="text-danger">*</span></label>
                            <select name="start_time" class="form-select" required>
                                @for($h=8; $h<=22; $h++)
                                    @foreach(['00', '30'] as $m)
                                        @php $t = sprintf("%02d:%s", $h, $m); @endphp
                                        <option value="{{ $t }}" {{ old('start_time') == $t ? 'selected' : '' }}>{{ $t }}</option>
                                    @endforeach
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">وقت النهاية <span class="text-danger">*</span></label>
                            <select name="end_time" class="form-select" required>
                                @for($h=8; $h<=23; $h++)
                                    @foreach(['00', '30'] as $m)
                                        @php $t = sprintf("%02d:%s", $h, $m); @endphp
                                        <option value="{{ $t }}" {{ old('end_time', '10:00') == $t ? 'selected' : '' }}>{{ $t }}</option>
                                    @endforeach
                                @endfor
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">كود الخصم</label>
                        <input type="text" name="coupon_code" class="form-control" value="{{ old('coupon_code') }}">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">ملاحظات إضافية</label>
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">تأكيد طلب الحجز</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
