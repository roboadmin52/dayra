@extends($layout)

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-body text-center">
                <img src="{{ $customer->qrImageUrl() }}" alt="QR Code" class="img-fluid mb-3" style="max-width: 200px;">
                <h3 class="card-title">{{ $customer->name }}</h3>
                <p class="text-muted">#{{ $customer->customer_code }}</p>
                <div class="d-grid gap-2">
                    <button class="btn {{ $customer->is_member ? 'btn-accent' : 'btn-outline-secondary' }}" id="toggleMemberBtn">
                        {{ $customer->is_member ? '⭐ عضو مميز' : 'ترقية لعضو' }}
                    </button>
                    @if($customer->is_blacklisted)
                        <div class="alert alert-danger mb-0">
                            <strong>🚫 محظور</strong><br>
                            <small>{{ $customer->blacklist_reason }}</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-dark text-white">معلومات التواصل</div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>الهاتف:</strong> {{ $customer->phone }}</li>
                <li class="list-group-item"><strong>البريد:</strong> {{ $customer->email ?? '---' }}</li>
                <li class="list-group-item"><strong>تاريخ الانضمام:</strong> {{ $customer->created_at->format('Y-m-d') }}</li>
            </ul>
        </div>

        <div class="card">
            <div class="card-header bg-dark text-white">ملاحظات الموظفين</div>
            <div class="card-body">
                <textarea class="form-control mb-2" id="customerNotes" rows="4">{{ $customer->notes }}</textarea>
                <button class="btn btn-primary btn-sm w-100" id="saveNotesBtn">حفظ الملاحظات</button>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="row mb-4 text-center">
            <div class="col-3">
                <div class="card bg-primary text-white py-3">
                    <h4 class="mb-0">{{ $customer->total_visits }}</h4>
                    <small>زيارة</small>
                </div>
            </div>
            <div class="col-3">
                <div class="card bg-accent text-white py-3">
                    <h4 class="mb-0">{{ number_format($customer->total_spending, 2) }}</h4>
                    <small>ج.م</small>
                </div>
            </div>
            <div class="col-3">
                <div class="card bg-secondary py-3 text-dark">
                    <h4 class="mb-0">{{ $customer->loyalty_points }}</h4>
                    <small>نقطة</small>
                </div>
            </div>
            <div class="col-3">
                <div class="card bg-light py-3">
                    <h4 class="mb-0">{{ $customer->last_visit_at ? $customer->last_visit_at->diffForHumans() : '---' }}</h4>
                    <small>آخر زيارة</small>
                </div>
            </div>
        </div>

        <ul class="nav nav-tabs mb-4" id="profileTabs" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#bookings">الحجوزات</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#sessions">الجلسات</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#points">النقاط</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#coupons">الكوبونات</button>
            </li>
        </ul>

        <div class="tab-content" id="profileTabsContent">
            <div class="tab-pane fade show active" id="bookings">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>الغرفة</th>
                            <th>الوقت</th>
                            <th>الأفراد</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customer->bookings as $booking)
                        <tr>
                            <td>{{ $booking->start_time->format('Y-m-d') }}</td>
                            <td>{{ $booking->room->name }}</td>
                            <td>{{ $booking->start_time->format('H:i') }}</td>
                            <td>{{ $booking->party_size }}</td>
                            <td><span class="badge bg-secondary badge-{{ $booking->status }}">{{ $booking->status }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center">لا يوجد حجوزات</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="tab-pane fade" id="sessions">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>مدة الجلسة</th>
                            <th>الإجمالي</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customer->sessions as $session)
                        <tr>
                            <td>{{ $session->opened_at->format('Y-m-d H:i') }}</td>
                            <td>{{ $session->total_minutes ?? '---' }} دقيقة</td>
                            <td>{{ number_format($session->total, 2) }} ج.م</td>
                            <td><span class="badge {{ $session->status === 'closed' ? 'bg-success' : 'bg-warning' }}">{{ $session->status }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center">لا يوجد جلسات</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="tab-pane fade" id="points">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5>سجل النقاط</h5>
                    @if(auth()->user()->isAdmin())
                    <div>
                        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#adjustPointsModal" data-type="add">+ إضافة</button>
                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#adjustPointsModal" data-type="deduct">- خصم</button>
                    </div>
                    @endif
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>النوع</th>
                            <th>النقاط</th>
                            <th>الرصيد</th>
                            <th>التفاصيل</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customer->loyaltyTransactions as $tx)
                        <tr>
                            <td>{{ $tx->created_at->format('Y-m-d H:i') }}</td>
                            <td>{{ $tx->type }}</td>
                            <td class="{{ $tx->points > 0 ? 'text-success' : 'text-danger' }}">{{ $tx->points }}</td>
                            <td>{{ $tx->balance_after }}</td>
                            <td><small>{{ $tx->description }}</small></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center">لا يوجد حركات</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="tab-pane fade" id="coupons">
                <table class="table">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>الكود</th>
                            <th>الخصم</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customer->couponUsages as $usage)
                        <tr>
                            <td>{{ $usage->used_at->format('Y-m-d') }}</td>
                            <td><code>{{ $usage->couponCode->code }}</code></td>
                            <td>{{ number_format($usage->discount_applied, 2) }} ج.م</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center">لم يتم استخدام كوبونات</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->isAdmin())
<!-- Adjust Points Modal -->
<div class="modal fade" id="adjustPointsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content text-start">
            <div class="modal-header">
                <h5 class="modal-title" id="adjustTitle">تعديل النقاط</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.customers.adjust-points', $customer->id) }}" method="POST">
                @csrf
                <input type="hidden" name="type" id="adjustType" value="adjusted_add">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">عدد النقاط</label>
                        <input type="number" name="points" class="form-control" required min="1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">السبب</label>
                        <textarea name="reason" class="form-control" required rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">تأكيد التعديل</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
    document.getElementById('saveNotesBtn').addEventListener('click', function() {
        const notes = document.getElementById('customerNotes').value;
        fetch('{{ route("customers.update-notes", $customer->id) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ notes: notes })
        })
        .then(response => response.json())
        .then(data => alert(data.message));
    });

    document.getElementById('toggleMemberBtn').addEventListener('click', function() {
        fetch('{{ route("customers.toggle-membership", $customer->id) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            this.textContent = data.is_member ? '⭐ عضو مميز' : 'ترقية لعضو';
            this.className = data.is_member ? 'btn btn-accent' : 'btn btn-outline-secondary';
            alert(data.message);
            window.location.reload();
        });
    });

    const adjustModal = document.getElementById('adjustPointsModal');
    if (adjustModal) {
        adjustModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const type = button.getAttribute('data-type');
            const typeInput = document.getElementById('adjustType');
            const title = document.getElementById('adjustTitle');

            typeInput.value = type === 'add' ? 'adjusted_add' : 'adjusted_deduct';
            title.textContent = type === 'add' ? 'إضافة نقاط يدوياً' : 'خصم نقاط يدوياً';
        });
    }
</script>
@endpush
