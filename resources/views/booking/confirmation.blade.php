@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 text-center">
        <div class="card shadow-sm border-0">
            <div class="card-body p-5">
                <div class="display-1 text-success mb-4">✅</div>
                <h2 class="mb-3">تم استلام طلب الحجز بنجاح</h2>
                <span class="badge bg-secondary mb-4 p-2 px-3 fs-6">بانتظار التأكيد</span>

                <div class="bg-light p-4 rounded mb-4 text-start">
                    <div class="row mb-2">
                        <div class="col-5 text-muted">رقم العميل:</div>
                        <div class="col-7 fw-bold">#{{ $booking->customer->customer_code }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-5 text-muted">الغرفة:</div>
                        <div class="col-7 fw-bold">{{ $booking->room->name }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-5 text-muted">التاريخ:</div>
                        <div class="col-7 fw-bold">{{ $booking->start_time->format('Y-m-d') }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-5 text-muted">الوقت:</div>
                        <div class="col-7 fw-bold">{{ $booking->start_time->format('H:i') }} إلى {{ $booking->end_time->format('H:i') }}</div>
                    </div>
                    <div class="row">
                        <div class="col-5 text-muted">عدد الأفراد:</div>
                        <div class="col-7 fw-bold">{{ $booking->party_size }}</div>
                    </div>
                </div>

                <div class="mb-4">
                    <img src="{{ $booking->customer->qrImageUrl() }}" alt="QR Code" class="img-fluid mb-2" style="max-width: 200px;">
                    <br>
                    <a href="{{ $booking->customer->qrImageUrl() }}" download class="btn btn-outline-primary btn-sm">حفظ صورة QR</a>
                </div>

                @if($booking->coupon_code_id)
                <div class="alert alert-info py-2">
                    سيتم تطبيق الخصم عند إنهاء الجلسة ✓
                </div>
                @endif

                <p class="text-muted mb-4">سيتم التواصل معك عبر الواتساب لتأكيد الحجز.</p>

                <a href="/" class="btn btn-primary px-5">العودة للرئيسية</a>
            </div>
        </div>
    </div>
</div>
@endsection
