@extends('layouts.pos')

@section('title', 'خروج ضيف')

@section('pos_content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-dark text-white py-3">
                <h5 class="mb-0">خروج ضيف: {{ $guest->label }}</h5>
            </div>
            <form action="{{ route('pos.guests.process-exit', [$session->id, $guest->id]) }}" method="POST">
                @csrf
                <div class="card-body p-4">
                    <!-- Step 1: Allocate Products -->
                    <h5 class="mb-3 border-bottom pb-2">1. تخصيص المنتجات للضيف</h5>
                    @if($orders->count() > 0)
                        <table class="table table-sm align-middle mb-4">
                            <thead class="table-light">
                                <tr>
                                    <th>المنتج</th>
                                    <th>المتبقي</th>
                                    <th style="width: 150px;">الكمية للضيف</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                    <tr>
                                        <td>{{ $order->product->name }}</td>
                                        <td>{{ $order->qty_remaining }}</td>
                                        <td>
                                            <input type="number" name="allocations[{{ $order->id }}]"
                                                   class="form-control form-control-sm"
                                                   min="0" max="{{ $order->qty_remaining }}" value="0">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-muted small mb-4">لا يوجد منتجات متبقية لتخصيصها.</p>
                    @endif

                    <!-- Step 2: Guest Bill & Payment -->
                    <h5 class="mb-3 border-bottom pb-2">2. حساب الضيف والدفع</h5>
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded">
                                <p class="mb-1 small text-muted">تقدير الوقت:</p>
                                <p class="mb-2"><strong>{{ $billEstimate['minutes'] }} دقيقة</strong> (محسوب {{ $billEstimate['billable'] }} دق)</p>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>تكلفة الوقت:</span>
                                    <span>{{ number_format($billEstimate['time_cost'], 2) }} ج.م</span>
                                </div>
                                @if($billEstimate['member_discount'] > 0)
                                    <div class="d-flex justify-content-between mb-1 text-success">
                                        <span>خصم العضوية:</span>
                                        <span>-{{ number_format($billEstimate['member_discount'], 2) }} ج.م</span>
                                    </div>
                                @endif
                                <div class="d-flex justify-content-between fw-bold mt-2 pt-2 border-top">
                                    <span>الإجمالي المستحق:</span>
                                    <span class="fs-5 text-primary">{{ number_format($billEstimate['total'], 2) }} ج.م</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">حالة الدفع</label>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="is_paid" id="paid_yes" value="1" checked>
                                        <label class="form-check-label" for="paid_yes">دفع الآن</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="is_paid" id="paid_no" value="0">
                                        <label class="form-check-label" for="paid_no">لم يدفع (يُضاف لحساب الجلسة)</label>
                                    </div>
                                </div>
                            </div>

                            <div id="payment_details">
                                <div class="mb-3">
                                    <label class="form-label">طريقة الدفع</label>
                                    <select name="method" class="form-select">
                                        <option value="cash">نقدي</option>
                                        <option value="instapay">إنستاباي</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">مرجع العملية (اختياري)</label>
                                    <input type="text" name="reference" class="form-control" placeholder="رقم التحويل مثلاً">
                                </div>
                            </div>

                            <div id="unpaid_details" class="d-none">
                                <div class="mb-3">
                                    <label class="form-label text-danger">سبب عدم الدفع <span class="text-danger">*</span></label>
                                    <textarea name="unpaid_note" class="form-control" rows="2" placeholder="لماذا لم يدفع الضيف الآن؟"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid mt-5">
                        <button type="submit" class="btn btn-primary btn-lg py-3 pos-btn">تأكيد خروج الضيف</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('input[name="is_paid"]').forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value == '1') {
                document.getElementById('payment_details').classList.remove('d-none');
                document.getElementById('unpaid_details').classList.add('d-none');
            } else {
                document.getElementById('payment_details').classList.add('d-none');
                document.getElementById('unpaid_details').classList.remove('d-none');
            }
        });
    });
</script>
@endpush
