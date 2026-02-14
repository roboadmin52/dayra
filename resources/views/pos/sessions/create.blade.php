@extends('layouts.pos')

@section('title', 'بدء جلسة جديدة')

@section('pos_content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0">بدء جلسة جديدة</h5>
            </div>
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-4 p-3 bg-light rounded">
                    <div class="me-3">
                        <i class="bi bi-person-circle fs-1 text-primary"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">{{ $customer->name }}</h5>
                        <p class="mb-0 text-muted small">كود العميل: #{{ $customer->customer_code }} | {{ $customer->phone }}</p>
                    </div>
                </div>

                @if($booking)
                    <div class="alert alert-info border-0 shadow-sm mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="link_booking" id="link_booking" value="1" checked>
                            <label class="form-check-label ms-2" for="link_booking">
                                <strong>📅 يوجد حجز لهذا العميل:</strong><br>
                                {{ $booking->room->name }} | {{ $booking->start_time->format('H:i') }}
                            </label>
                        </div>
                    </div>
                @endif

                <form action="{{ route('pos.sessions.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                    @if($booking)
                        <input type="hidden" name="booking_id" id="hidden_booking_id" value="{{ $booking->id }}">
                    @endif

                    <div class="mb-3">
                        <label class="form-label">الغرفة</label>
                        <select name="room_id" id="room_id" class="form-select form-select-lg" required>
                            <option value="">اختر الغرفة...</option>
                            @foreach($rooms as $room)
                                <option value="{{ $room->id }}" {{ ($booking && $booking->room_id == $room->id) ? 'selected' : '' }}>
                                    {{ $room->name }} ({{ $room->price_per_hour }} ج.م/ساعة)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">عدد الأفراد</label>
                        <input type="number" name="party_size" id="party_size" class="form-control form-control-lg" min="1" value="{{ $booking ? $booking->party_size : 1 }}" required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg py-3 pos-btn">
                            <i class="bi bi-play-fill me-1"></i> بدء الجلسة الآن
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const linkBookingCheckbox = document.getElementById('link_booking');
    if (linkBookingCheckbox) {
        linkBookingCheckbox.addEventListener('change', function() {
            const hiddenBookingId = document.getElementById('hidden_booking_id');
            if (this.checked) {
                hiddenBookingId.value = "{{ $booking->id ?? '' }}";
            } else {
                hiddenBookingId.value = "";
            }
        });
    }
</script>
@endpush
