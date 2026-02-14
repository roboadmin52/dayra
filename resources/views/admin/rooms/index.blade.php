@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>إدارة الغرف</h2>
    <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">إضافة غرفة جديدة</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th>الترتيب</th>
                    <th>الاسم</th>
                    <th>السعر/ساعة</th>
                    <th>السعة (مرنة/قصوى)</th>
                    <th>الحالة</th>
                    <th>النظافة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rooms as $room)
                    <tr class="{{ $room->trashed() ? 'table-light text-muted' : '' }}">
                        <td>{{ $room->sort_order }}</td>
                        <td><strong>{{ $room->name }}</strong></td>
                        <td>{{ number_format($room->price_per_hour, 0) }} ج.م</td>
                        <td>{{ $room->capacity_soft }} / {{ $room->capacity_hard }}</td>
                        <td>
                            @if($room->status === 'active') <span class="badge bg-success">نشط</span>
                            @elseif($room->status === 'maintenance') <span class="badge bg-warning text-dark">صيانة</span>
                            @else <span class="badge bg-secondary">غير نشط</span> @endif
                        </td>
                        <td>
                            @if($room->cleaning_status === 'ready') <span class="badge bg-info text-white">جاهزة</span>
                            @else <span class="badge bg-danger">تحتاج تنظيف</span> @endif
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('admin.rooms.edit', $room->id) }}" class="btn btn-sm btn-outline-dark">تعديل</a>
                                @if($room->trashed())
                                    <form action="{{ route('admin.rooms.restore', $room->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success">استعادة</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.rooms.destroy', $room->id) }}" method="POST" onsubmit="return confirm('تعطيل هذه الغرفة؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">تعطيل</button>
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
@endsection
