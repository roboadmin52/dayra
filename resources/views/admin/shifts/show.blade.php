@extends('layouts.app')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.shifts') }}" class="text-decoration-none"><i class="bi bi-arrow-right"></i> العودة لقائمة الشفتات</a>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-dark text-white">معلومات الشفت</div>
            <div class="card-body">
                <p class="mb-2 text-muted small">الموظف:</p>
                <h5 class="mb-3">{{ $shift->staff->name }}</h5>

                <p class="mb-2 text-muted small">الحالة:</p>
                <h5 class="mb-3">
                    @if($shift->status === 'open') <span class="text-success">🟢 مفتوح</span>
                    @elseif($shift->status === 'closed') <span class="text-primary">✅ مُغلق</span>
                    @else <span class="text-danger">⚠️ إغلاق إجباري</span> @endif
                </h5>

                <hr>

                <p class="mb-1"><strong>البداية:</strong> {{ $shift->opened_at->format('Y-m-d H:i') }}</p>
                <p class="mb-1"><strong>النهاية:</strong> {{ $shift->closed_at ? $shift->closed_at->format('Y-m-d H:i') : '---' }}</p>
                <p class="mb-0"><strong>المدة:</strong> {{ $shift->opened_at->diffForHumans($shift->closed_at ?? now(), true) }}</p>

                @if($shift->status !== 'open')
                    <hr>
                    <p class="mb-1"><strong>المتوقع:</strong> {{ number_format($shift->expected_cash, 2) }} ج.م</p>
                    <p class="mb-1"><strong>الفعلي:</strong> {{ number_format($shift->counted_cash, 2) }} ج.م</p>
                    <p class="mb-0"><strong>الفرق:</strong> <span class="{{ $shift->difference < 0 ? 'text-danger' : 'text-success' }}">{{ number_format($shift->difference, 2) }} ج.م</span></p>
                    @if($shift->close_note)
                        <p class="mt-2 mb-0 small"><strong>ملاحظة:</strong> {{ $shift->close_note }}</p>
                    @endif
                @endif

                @if($shift->status === 'force_closed')
                    <div class="alert alert-warning mt-3 small mb-0">
                        <strong>سبب الإغلاق الإجباري:</strong><br>
                        {{ $shift->override_reason }}<br>
                        <small>بواسطة: {{ $shift->overrideByStaff->name }}</small>
                    </div>
                @endif
            </div>
        </div>

        @if($shift->status === 'open')
        <div class="card border-danger shadow-sm">
            <div class="card-header bg-danger text-white font-bold">إغلاق إجباري</div>
            <div class="card-body">
                <form action="{{ route('admin.shifts.force-close', $shift->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small">النقدي الفعلي:</label>
                        <input type="number" name="counted_cash" step="0.01" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">سبب الإغلاق الإجباري:</label>
                        <textarea name="override_reason" class="form-control" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger w-100" onclick="return confirm('هل أنت متأكد من الإغلاق الإجباري لهذا الشفت؟')">تأكيد الإغلاق الإجباري</button>
                </form>
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light">المدفوعات خلال الشفت</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>الوقت</th>
                            <th>العميل</th>
                            <th>المبلغ</th>
                            <th>الطريقة</th>
                            <th>المرجع</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($shift->payments as $payment)
                            <tr>
                                <td>{{ $payment->paid_at->format('H:i') }}</td>
                                <td>{{ $payment->session->customer->name }}</td>
                                <td>{{ number_format($payment->amount, 2) }} ج.م</td>
                                <td><span class="badge bg-light text-dark border">{{ $payment->method }}</span></td>
                                <td><small class="text-muted">{{ $payment->reference ?? '---' }}</small></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">لا يوجد مدفوعات مسجلة</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
