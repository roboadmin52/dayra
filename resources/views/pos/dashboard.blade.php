@extends('layouts.pos')

@section('title', 'لوحة التحكم')

@section('pos_content')
<div class="row mb-4">
    <div class="col-md-12">
        <form action="{{ route('pos.search') }}" method="POST">
            @csrf
            <div class="input-group input-group-lg">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="query" id="pos-search-input" class="form-control border-start-0" placeholder="امسح QR أو ابحث بالتليفون أو الكود..." autofocus>
            </div>
        </form>
    </div>
</div>

@if(session('not_found'))
<div class="card border-primary mb-4 shadow-sm">
    <div class="card-header bg-primary text-white">عميل جديد</div>
    <div class="card-body">
        <form action="{{ route('pos.customers.quick-create') }}" method="POST">
            @csrf
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small">الاسم</label>
                    <input type="text" name="name" class="form-control" required autofocus>
                </div>
                <div class="col-md-4">
                    <label class="form-label small">رقم الموبايل</label>
                    <input type="text" name="phone" class="form-control" value="{{ session('search_query') }}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">البريد (اختياري)</label>
                    <input type="email" name="email" class="form-control">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">إنشاء العميل</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted small">جلسات مفتوحة</h6>
                <h3 class="mb-0">{{ $openSessions->count() }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted small">حجوزات اليوم</h6>
                <h3 class="mb-0">{{ $todayBookingsCount }} <small class="fs-6 text-muted">({{ $pendingBookingsCount }} بانتظار)</small></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted small">إيراد الشفت</h6>
                <h3 class="mb-0">{{ number_format($shiftRevenue, 2) }} <small class="fs-6 text-muted">ج.م</small></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted small">تنبيهات</h6>
                <h3 class="mb-0 text-danger">{{ $lowStockCount + $staleSessionsCount }}</h3>
            </div>
        </div>
    </div>
</div>

@if($nextBooking)
<div class="alert alert-info border-0 shadow-sm mb-4">
    <i class="bi bi-clock me-2"></i>
    <strong>أقرب حجز:</strong> {{ $nextBooking->room->name }} - {{ $nextBooking->start_time->format('H:i') }}
    ({{ $nextBooking->customer->name }}) - بعد {{ $nextBooking->start_time->diffForHumans() }}
</div>
@endif

<h5 class="mb-3">الجلسات المفتوحة</h5>
<div class="row g-3" id="open-sessions-container">
    @forelse($openSessions as $session)
        <div class="col-md-4">
            <div class="card border-0 shadow-sm {{ $session->opened_at->diffInHours(now()) >= 8 ? 'border-start border-danger border-4' : '' }}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="card-title mb-0">{{ $session->customer->name }}</h6>
                        <span class="badge bg-light text-dark">{{ $session->party_size }} أفراد</span>
                    </div>
                    <p class="small text-muted mb-3">
                        <i class="bi bi-geo-alt"></i> {{ $session->segments->last()->room->name }}<br>
                        <i class="bi bi-stopwatch"></i> منذ <span class="session-timer" data-start="{{ $session->opened_at->toIso8601String() }}">00:00:00</span>
                    </p>
                    <a href="{{ route('pos.sessions.show', $session->id) }}" class="btn btn-primary w-100 pos-btn">فتح الجلسة</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox display-4"></i>
                <p>لا يوجد جلسات مفتوحة حالياً</p>
            </div>
        </div>
    @endforelse
</div>
@endsection

@push('scripts')
<script>
    function updateSessionTimers() {
        document.querySelectorAll('.session-timer').forEach(function(timer) {
            const start = new Date(timer.dataset.start).getTime();
            const now = new Date().getTime();
            const diff = now - start;

            const hours = Math.floor(diff / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);

            timer.innerHTML =
                (hours < 10 ? "0" + hours : hours) + ":" +
                (minutes < 10 ? "0" + minutes : minutes) + ":" +
                (seconds < 10 ? "0" + seconds : seconds);
        });
    }
    setInterval(updateSessionTimers, 1000);
    updateSessionTimers();

    // Auto-refresh stats every 30 seconds
    /*
    setInterval(function() {
        // Fetch dashboard data via AJAX and update UI
    }, 30000);
    */
</script>
@endpush
