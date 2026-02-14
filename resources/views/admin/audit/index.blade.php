@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>سجل العمليات (Audit Log)</h2>
    <a href="{{ route('admin.audit.export') }}" class="btn btn-outline-dark"><i class="bi bi-download"></i> تصدير CSV</a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-2">
                <label class="form-label small">الموظف</label>
                <select name="staff_id" class="form-select">
                    <option value="">الكل</option>
                    @foreach($staffMembers as $s)
                        <option value="{{ $s->id }}" {{ request('staff_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">الكيان</label>
                <input type="text" name="entity_type" class="form-control" value="{{ request('entity_type') }}" placeholder="booking, session...">
            </div>
            <div class="col-md-2">
                <label class="form-label small">العملية</label>
                <input type="text" name="action" class="form-control" value="{{ request('action') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small">من تاريخ</label>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small">إلى تاريخ</label>
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">بحث</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="bg-light">
                <tr>
                    <th>الوقت</th>
                    <th>الموظف</th>
                    <th>العملية</th>
                    <th>الكيان</th>
                    <th>التفاصيل</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                    <tr>
                        <td nowrap>{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                        <td>{{ $log->staff->name ?? 'System' }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $log->action }}</span></td>
                        <td>{{ $log->entity_type }} #{{ $log->entity_id }}</td>
                        <td>
                            @if($log->metadata)
                                <button class="btn btn-sm btn-link p-0 text-decoration-none" type="button" data-bs-toggle="collapse" data-bs-target="#meta-{{ $log->id }}">
                                    عرض البيانات
                                </button>
                                <div class="collapse" id="meta-{{ $log->id }}">
                                    <pre class="bg-light p-2 rounded mt-1 mb-0" style="font-size: 10px;">{{ json_encode($log->metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                </div>
                            @else
                                ---
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">
        {{ $logs->appends(request()->query())->links() }}
    </div>
</div>
@endsection
