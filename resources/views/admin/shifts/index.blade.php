@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>إدارة الشفتات</h2>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label small">الموظف</label>
                <select name="staff_id" class="form-select">
                    <option value="">الكل</option>
                    @foreach($staffMembers as $s)
                        <option value="{{ $s->id }}" {{ request('staff_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">الحالة</label>
                <select name="status" class="form-select">
                    <option value="">الكل</option>
                    <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>مفتوح</option>
                    <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>مغلق</option>
                    <option value="force_closed" {{ request('status') == 'force_closed' ? 'selected' : '' }}>إغلاق إجباري</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">من تاريخ</label>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small">إلى تاريخ</label>
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">تصفية</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th>الموظف</th>
                    <th>البداية</th>
                    <th>النهاية</th>
                    <th>المتوقع</th>
                    <th>الفعلي</th>
                    <th>الفرق</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($shifts as $shift)
                    <tr class="{{ $shift->status === 'open' ? 'table-warning' : '' }}">
                        <td><strong>{{ $shift->staff->name }}</strong></td>
                        <td>{{ $shift->opened_at->format('Y-m-d H:i') }}</td>
                        <td>{{ $shift->closed_at ? $shift->closed_at->format('Y-m-d H:i') : '---' }}</td>
                        <td>{{ number_format($shift->expected_cash, 2) }}</td>
                        <td>{{ $shift->counted_cash !== null ? number_format($shift->counted_cash, 2) : '---' }}</td>
                        <td>
                            @if($shift->difference !== null)
                                <span class="{{ $shift->difference < 0 ? 'text-danger' : ($shift->difference > 0 ? 'text-success' : '') }}">
                                    {{ number_format($shift->difference, 2) }}
                                </span>
                            @else
                                ---
                            @endif
                        </td>
                        <td>
                            @if($shift->status === 'open')
                                <span class="badge bg-success">🟢 مفتوح</span>
                            @elseif($shift->status === 'closed')
                                <span class="badge bg-primary">✅ مُغلق</span>
                            @else
                                <span class="badge bg-danger">⚠️ إغلاق إجباري</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.shifts.show', $shift->id) }}" class="btn btn-sm btn-outline-dark">التفاصيل</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $shifts->links() }}
    </div>
</div>
@endsection
