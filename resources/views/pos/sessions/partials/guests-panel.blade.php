<div class="card border-0 shadow-sm">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h6 class="mb-0">الضيوف</h6>
        <span class="badge bg-secondary">{{ $session->guests->count() }}</span>
    </div>
    <div class="card-body p-3">
        @php $activeGuestsCount = $session->guests->whereNull('left_at')->count(); @endphp

        @foreach($session->guests as $guest)
            <div class="card mb-3 {{ $guest->left_at ? 'bg-light border-0' : 'border-success' }}">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="mb-0">
                            @if(!$guest->left_at)
                                <i class="bi bi-check-circle-fill text-success me-1"></i>
                            @else
                                <i class="bi bi-x-circle text-muted me-1"></i>
                            @endif
                            {{ $guest->label }}
                        </h6>
                        @if(!$guest->left_at)
                            <small class="text-muted session-timer" data-start="{{ $guest->joined_at->toIso8601String() }}">00:00:00</small>
                        @else
                            <small class="text-muted">خرج {{ $guest->left_at->format('H:i') }}</small>
                        @endif
                    </div>

                    @if(!$guest->left_at)
                        @if($activeGuestsCount > 1)
                            <a href="{{ route('pos.guests.exit', [$session->id, $guest->id]) }}" class="btn btn-outline-primary btn-sm w-100 mt-2">خروج ضيف</a>
                        @else
                            <a href="{{ route('pos.guests.exit', [$session->id, $guest->id]) }}" class="btn btn-outline-danger btn-sm w-100 mt-2">إنهاء الجلسة (آخر ضيف)</a>
                        @endif
                    @else
                        <div class="d-flex justify-content-between small mt-2 pt-2 border-top">
                            <span>الإجمالي: {{ number_format($guest->total, 2) }} ج.م</span>
                            <span class="badge {{ $guest->is_paid ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $guest->is_paid ? 'مدفوع' : 'غير مدفوع' }}
                            </span>
                        </div>
                        @if(!$guest->is_paid && $guest->unpaid_note)
                            <p class="small text-danger mb-0 mt-1"><i class="bi bi-info-circle me-1"></i> {{ $guest->unpaid_note }}</p>
                        @endif
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
