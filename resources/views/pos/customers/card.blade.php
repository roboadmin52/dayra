@extends('layouts.pos')

@section('title', 'بطاقة العميل')

@section('pos_content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-lg">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0">بطاقة العميل</h5>
                <span class="badge bg-light text-dark">#{{ $customer->customer_code }}</span>
            </div>
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <h2 class="mb-1">{{ $customer->name }}</h2>
                    <p class="text-muted mb-2"><i class="bi bi-phone"></i> {{ $customer->phone }}</p>
                    @if($customer->is_member)
                        <span class="badge bg-accent px-3 py-2"><i class="bi bi-star-fill me-1"></i> عضو مميز</span>
                    @endif
                </div>

                <div class="row g-3 mb-4 text-center">
                    <div class="col-6">
                        <div class="p-3 bg-light rounded shadow-sm">
                            <h4 class="mb-0">{{ $customer->loyalty_points }}</h4>
                            <small class="text-muted">نقاط (≈ {{ number_format($customer->loyalty_points * 0.1, 2) }} ج.م)</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded shadow-sm">
                            <h4 class="mb-0">{{ $customer->total_visits }}</h4>
                            <small class="text-muted">زيارات | آخرها {{ $customer->last_visit_at ? $customer->last_visit_at->format('Y-m-d') : '---' }}</small>
                        </div>
                    </div>
                </div>

                @if($customer->is_blacklisted)
                    <div class="alert alert-danger border-0 shadow-sm mb-4">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-exclamation-octagon-fill fs-2 me-3"></i>
                            <div>
                                <h5 class="alert-heading mb-1">هذا العميل محظور!</h5>
                                <p class="mb-0 small">السبب: {{ $customer->blacklist_reason }}</p>
                            </div>
                        </div>
                        @if(auth()->user()->isAdmin())
                            <div class="mt-3 d-flex gap-2">
                                <button class="btn btn-sm btn-outline-danger">رفع الحظر</button>
                                <a href="#" class="btn btn-sm btn-danger">تجاوز وبدء جلسة</a>
                            </div>
                        @endif
                    </div>
                @endif

                @if($openSession)
                    <div class="alert alert-success border-0 shadow-sm mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1"><i class="bi bi-play-circle-fill me-2"></i> جلسة مفتوحة حالياً</h6>
                                <p class="mb-0 small">{{ $openSession->segments->last()->room->name }} - منذ {{ $openSession->opened_at->diffInMinutes(now()) }} دقيقة</p>
                            </div>
                            <a href="{{ route('pos.sessions.show', $openSession->id) }}" class="btn btn-success">فتح الجلسة</a>
                        </div>
                    </div>
                @endif

                @if($todayBooking)
                    <div class="alert alert-info border-0 shadow-sm mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1"><i class="bi bi-calendar-check-fill me-2"></i> حجز اليوم</h6>
                                <p class="mb-0 small">{{ $todayBooking->room->name }} | {{ $todayBooking->start_time->format('H:i') }}</p>
                            </div>
                            <a href="{{ route('pos.sessions.create', ['customer_id' => $customer->id, 'booking_id' => $todayBooking->id]) }}" class="btn btn-info text-white">تسجيل وصول للحجز</a>
                        </div>
                    </div>
                @endif

                <div class="d-grid gap-3">
                    @if(!$openSession && (!$customer->is_blacklisted || auth()->user()->isAdmin()))
                        <a href="{{ route('pos.sessions.create', ['customer_id' => $customer->id]) }}" class="btn btn-primary btn-lg pos-btn py-3">
                            <i class="bi bi-plus-lg me-2"></i> بدء جلسة جديدة
                        </a>
                    @endif
                    <a href="{{ route('pos.customers.show', $customer->id) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-person-lines-fill me-2"></i> عرض الملف الشخصي الكامل
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
