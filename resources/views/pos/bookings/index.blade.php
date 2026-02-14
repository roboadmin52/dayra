@extends('layouts.pos')

@section('title', 'إدارة الحجوزات')

@section('pos_content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>إدارة الحجوزات</h4>
    <a href="{{ route('booking.form') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> حجز جديد</a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-2">
                <label class="form-label small text-muted">التاريخ</label>
                <input type="date" name="date" class="form-control" value="{{ request('date') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted">الغرفة</label>
                <select name="room_id" class="form-select">
                    <option value="">الكل</option>
                    @foreach($rooms as $r)
                        <option value="{{ $r->id }}" {{ request('room_id') == $r->id ? 'selected' : '' }}>{{ $r->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted">الحالة</label>
                <select name="status" class="form-select">
                    <option value="">الكل</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>بانتظار</option>
                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>مؤكد</option>
                    <option value="checked_in" {{ request('status') == 'checked_in' ? 'selected' : '' }}>تم الوصول</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted">بحث اسم/تليفون</label>
                <input type="text" name="q" class="form-control" value="{{ request('q') }}" placeholder="...">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-dark w-100">تصفية</button>
            </div>
        </form>
    </div>
</div>

<ul class="nav nav-pills mb-4">
    <li class="nav-item">
        <a class="nav-link {{ !request('tab') ? 'active' : '' }}" href="{{ route('pos.bookings') }}">الكل</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request('tab') == 'pending' ? 'active' : '' }}" href="{{ route('pos.bookings', ['tab' => 'pending']) }}">بانتظار التأكيد</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request('tab') == 'confirmed' ? 'active' : '' }}" href="{{ route('pos.bookings', ['tab' => 'confirmed']) }}">المؤكدة</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request('tab') == 'today' ? 'active' : '' }}" href="{{ route('pos.bookings', ['tab' => 'today']) }}">اليوم</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request('tab') == 'upcoming' ? 'active' : '' }}" href="{{ route('pos.bookings', ['tab' => 'upcoming']) }}">القادمة</a>
    </li>
</ul>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th>الوقت</th>
                    <th>الغرفة</th>
                    <th>العميل</th>
                    <th>الأفراد</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $booking->start_time->format('H:i') }}</div>
                            <div class="small text-muted">{{ $booking->start_time->format('Y-m-d') }}</div>
                        </td>
                        <td>{{ $booking->room->name }}</td>
                        <td>
                            <div>{{ $booking->customer->name }}</div>
                            <div class="small text-muted">{{ $booking->customer->phone }}</div>
                        </td>
                        <td>{{ $booking->party_size }}</td>
                        <td>
                            @php
                                $badgeClass = [
                                    'pending' => 'bg-warning text-dark',
                                    'confirmed' => 'bg-success',
                                    'checked_in' => 'bg-info',
                                    'no_show' => 'bg-dark',
                                    'canceled' => 'bg-danger',
                                    'rejected' => 'bg-danger'
                                ][$booking->status] ?? 'bg-secondary';

                                $statusLabel = [
                                    'pending' => 'بانتظار',
                                    'confirmed' => 'مؤكد',
                                    'checked_in' => 'تم الوصول',
                                    'no_show' => 'لم يحضر',
                                    'canceled' => 'ملغي',
                                    'rejected' => 'مرفوض'
                                ][$booking->status] ?? $booking->status;
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ $statusLabel }}</span>
                        </td>
                        <td>
                            <div class="btn-group">
                                @if($booking->status == 'pending')
                                    <button class="btn btn-sm btn-outline-success" onclick="confirmBooking({{ $booking->id }})">تأكيد</button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="rejectBooking({{ $booking->id }})">رفض</button>
                                    <button class="btn btn-sm btn-outline-primary" onclick="sendWaRequest({{ $booking->id }})"><i class="bi bi-whatsapp"></i></button>
                                @endif

                                @if($booking->status == 'confirmed')
                                    <a href="{{ route('pos.sessions.create', ['customer_id' => $booking->customer_id, 'booking_id' => $booking->id]) }}" class="btn btn-sm btn-primary">وصول</a>
                                    <button class="btn btn-sm btn-outline-danger" onclick="cancelBooking({{ $booking->id }})">إلغاء</button>
                                    <button class="btn btn-sm btn-outline-primary" onclick="sendWaReminder({{ $booking->id }})"><i class="bi bi-whatsapp"></i></button>
                                @endif

                                @if($booking->status == 'checked_in')
                                    @php $openSession = $booking->customer->sessions()->where('status', 'open')->first(); @endphp
                                    @if($openSession)
                                        <a href="{{ route('pos.sessions.show', $openSession->id) }}" class="btn btn-sm btn-outline-info">فتح الجلسة</a>
                                    @endif
                                @endif

                                <button type="button" class="btn btn-sm btn-light border dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown"></button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('pos.customers.show', $booking->customer_id) }}">ملف العميل</a></li>
                                    @if(in_array($booking->status, ['pending', 'confirmed']))
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item text-danger" href="#" onclick="cancelBooking({{ $booking->id }})">إلغاء الحجز</a></li>
                                    @endif
                                </ul>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">
        {{ $bookings->appends(request()->query())->links() }}
    </div>
</div>

<!-- Simple invisible forms for actions -->
<form id="confirm-form" method="POST" class="d-none"> @csrf </form>
<form id="reject-form" method="POST" class="d-none"> @csrf <input type="hidden" name="reason" value="تم الرفض من قبل الموظف"> </form>
<form id="cancel-form" method="POST" class="d-none"> @csrf <input type="hidden" name="reason" value="تم الإلغاء بناء على طلب العميل"> </form>

@endsection

@push('scripts')
<script>
    function confirmBooking(id) {
        if(confirm('تأكيد هذا الحجز؟')) {
            const form = document.getElementById('confirm-form');
            form.action = `/pos/bookings/${id}/confirm`;
            form.submit();
        }
    }
    function rejectBooking(id) {
        if(confirm('رفض هذا الحجز؟')) {
            const form = document.getElementById('reject-form');
            form.action = `/pos/bookings/${id}/reject`;
            form.submit();
        }
    }
    function cancelBooking(id) {
        if(confirm('إلغاء هذا الحجز؟')) {
            const form = document.getElementById('cancel-form');
            form.action = `/pos/bookings/${id}/cancel`;
            form.submit();
        }
    }
    function sendWaRequest(id) {
        fetch(`/pos/bookings/${id}/send-confirmation`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        })
        .then(res => res.json())
        .then(data => window.open(data.link, '_blank'));
    }
</script>
@endpush
