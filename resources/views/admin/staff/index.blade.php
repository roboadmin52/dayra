@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>إدارة الموظفين</h2>
    <a href="{{ route('admin.staff.create') }}" class="btn btn-primary">إضافة موظف جديد</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th>الاسم</th>
                    <th>البريد</th>
                    <th>الدور</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($staffMembers as $staff)
                    <tr class="{{ $staff->trashed() ? 'table-light text-muted' : '' }}">
                        <td><strong>{{ $staff->name }}</strong></td>
                        <td>{{ $staff->email }}</td>
                        <td>
                            @if($staff->role === 'admin') <span class="badge bg-danger">مدير</span>
                            @else <span class="badge bg-dark">موظف استقبال</span> @endif
                        </td>
                        <td>
                            @if($staff->is_active && !$staff->trashed()) <span class="badge bg-success">نشط</span>
                            @else <span class="badge bg-secondary">غير نشط</span> @endif
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('admin.staff.edit', $staff->id) }}" class="btn btn-sm btn-outline-dark">تعديل</a>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#updatePinModal" data-id="{{ $staff->id }}" data-name="{{ $staff->name }}">تعيين PIN</button>
                                @if(!$staff->trashed())
                                    <form action="{{ route('admin.staff.destroy', $staff->id) }}" method="POST" onsubmit="return confirm('تعطيل هذا الموظف؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">تعطيل</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.staff.restore', $staff->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success">استعادة</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Update PIN Modal -->
<div class="modal fade" id="updatePinModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تحديث رمز PIN</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="pinForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="small text-muted mb-3">الموظف: <strong id="pinStaffName"></strong></p>
                    <div class="mb-3">
                        <label class="form-label small">رمز PIN الجديد (4 أرقام)</label>
                        <input type="password" name="pin" class="form-control text-center fs-4" maxlength="4" pattern="[0-9]*" inputmode="numeric" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary w-100">حفظ الرمز الجديد</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const pinModal = document.getElementById('updatePinModal');
    if (pinModal) {
        pinModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const staffId = button.getAttribute('data-id');
            const staffName = button.getAttribute('data-name');

            document.getElementById('pinStaffName').textContent = staffName;
            document.getElementById('pinForm').action = `/admin/staff/${staffId}/update-pin`;
        });
    }
</script>
@endpush
