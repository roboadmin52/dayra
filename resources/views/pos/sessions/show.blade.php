@extends('layouts.pos')

@section('title', 'تفاصيل الجلسة #' . $session->id)

@section('pos_content')
<!-- Session Header -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h4 class="mb-1">جلسة #{{ $session->id }} | {{ $session->customer->name }}</h4>
                <p class="text-muted mb-0">
                    <i class="bi bi-phone"></i> {{ $session->customer->phone }} |
                    <i class="bi bi-geo-alt"></i> {{ $session->segments->last()->room->name }} |
                    <i class="bi bi-people"></i> {{ $session->party_size }} أفراد
                </p>
            </div>
            <div class="col-md-3 text-center border-start border-end">
                <div class="text-muted small">المدة</div>
                <h3 class="mb-0 session-timer" data-start="{{ $session->opened_at->toIso8601String() }}">00:00:00</h3>
            </div>
            <div class="col-md-3 text-end">
                <div class="text-muted small">تقدير الحساب</div>
                <h3 class="mb-0 text-primary"><span id="header-est-total">{{ number_format($billing['net_total'], 2) }}</span> <small class="fs-6">ج.م</small></h3>
            </div>
        </div>
        <hr>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#changeRoomModal">
                <i class="bi bi-arrow-left-right me-1"></i> تغيير الغرفة
            </button>
            <button class="btn btn-outline-secondary" id="session-notes-btn">
                <i class="bi bi-pencil-square me-1"></i> ملاحظات
            </button>
            <div class="flex-grow-1"></div>
            <a href="{{ route('pos.sessions.checkout', $session->id) }}" class="btn btn-danger px-4 pos-btn">
                <i class="bi bi-receipt me-1"></i> إنهاء الجلسة
            </a>
        </div>
        <div id="session-notes-container" class="mt-3 d-none">
            <textarea class="form-control" rows="2" placeholder="أضف ملاحظاتك هنا...">{{ $session->notes }}</textarea>
            <button class="btn btn-primary btn-sm mt-2" id="save-session-notes">حفظ</button>
        </div>
    </div>
</div>

<!-- Room Path Timeline -->
<div class="card border-0 shadow-sm mb-4 small">
    <div class="card-body py-2">
        <i class="bi bi-pin-map me-2"></i> <strong>مسار الغرف:</strong>
        @foreach($session->segments as $seg)
            <span class="ms-3 border-start ps-2">
                ● {{ $seg->room->name }}: {{ $seg->start_time->format('H:i') }} → {{ $seg->end_time ? $seg->end_time->format('H:i') : 'الآن' }}
                ({{ $seg->start_time->diffInMinutes($seg->end_time ?? now()) }} دق)
            </span>
        @endforeach
    </div>
</div>

<!-- Manual Discount Modal -->
<div class="modal fade" id="manualDiscountModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تطبيق خصم يدوي</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('pos.discounts.store', $session->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small">النطاق</label>
                        <select name="session_guest_id" class="form-select">
                            <option value="">الجلسة كاملة</option>
                            @foreach($session->guests as $guest)
                                <option value="{{ $guest->id }}">{{ $guest->label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">يُطبق على</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="scope" value="time" checked>
                                <label class="form-check-label">الوقت فقط</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="scope" value="products">
                                <label class="form-check-label">المنتجات فقط</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="scope" value="total">
                                <label class="form-check-label">الإجمالي</label>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label small">النوع</label>
                            <select name="type" class="form-select">
                                <option value="percentage">نسبة مئوية (%)</option>
                                <option value="fixed">مبلغ ثابت (ج.م)</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small">القيمة</label>
                            <input type="number" name="value" step="0.01" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">السبب (إجباري - 5 أحرف على الأقل)</label>
                        <textarea name="internal_note" class="form-control" rows="2" required minlength="5"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">رمز PIN للموظف</label>
                        <input type="password" name="pin" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">تطبيق الخصم</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Three Panel Layout -->
<div class="row g-4">
    <!-- Left Panel: Guests -->
    <div class="col-md-4">
        <div id="guests-panel-container">
            @include('pos.sessions.partials.guests-panel')
        </div>
    </div>

    <!-- Middle Panel: Products -->
    <div class="col-md-4">
        <div id="products-panel-container">
            @include('pos.sessions.partials.products-panel')
        </div>
    </div>

    <!-- Right Panel: Billing -->
    <div class="col-md-4">
        <div id="billing-panel-container">
            @include('pos.sessions.partials.billing-panel')
        </div>
    </div>
</div>

<!-- Change Room Modal -->
<div class="modal fade" id="changeRoomModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تغيير الغرفة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('pos.sessions.change-room', $session->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>الغرفة الحالية: <strong>{{ $session->segments->last()->room->name }}</strong></p>
                    <div class="mb-3">
                        <label class="form-label">الغرفة الجديدة</label>
                        <select name="new_room_id" class="form-select" required>
                            @foreach($rooms as $room)
                                <option value="{{ $room->id }}">{{ $room->name }} ({{ $room->price_per_hour }} ج.م/ساعة)</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">تأكيد التغيير</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Live duration timer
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

    // Refresh billing data every 60 seconds
    function refreshBilling() {
        fetch('{{ route("pos.sessions.billing-data", $session->id) }}')
            .then(res => res.json())
            .then(data => {
                document.getElementById('header-est-total').innerText = parseFloat(data.net_total).toLocaleString(undefined, {minimumFractionDigits: 2});
                // Update other elements in billing panel if needed
            });
    }
    setInterval(refreshBilling, 60000);

    // Toggle notes
    document.getElementById('session-notes-btn').addEventListener('click', function() {
        document.getElementById('session-notes-container').classList.toggle('d-none');
    });

    document.getElementById('save-session-notes').addEventListener('click', function() {
        const notes = document.querySelector('#session-notes-container textarea').value;
        // AJAX save here
        alert('تم حفظ الملاحظات (قيد التنفيذ)');
        document.getElementById('session-notes-container').classList.add('d-none');
    });
</script>
@endpush
