@extends('layouts.pos')

@section('title', 'تم إنهاء الجلسة')

@section('pos_content')
<div class="row justify-content-center">
    <div class="col-md-6 text-center">
        <div class="card border-0 shadow-sm p-5">
            <div class="display-1 text-success mb-4">
                <i class="bi bi-check-circle"></i>
            </div>
            <h2 class="mb-4">تم إغلاق الجلسة بنجاح</h2>

            <div class="row g-3 mb-5">
                <div class="col-6">
                    <div class="p-3 bg-light rounded">
                        <small class="text-muted d-block mb-1">الإجمالي</small>
                        <h4 class="mb-0">{{ number_format($session->total, 2) }} ج.م</h4>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 bg-light rounded">
                        <small class="text-muted d-block mb-1">النقاط المكتسبة</small>
                        <h4 class="mb-0 text-primary">+{{ $session->points_earned }}</h4>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-3 mb-4">
                <a href="{{ $whatsappLink }}" target="_blank" class="btn btn-success btn-lg py-3 pos-btn">
                    <i class="bi bi-whatsapp me-2"></i> واتساب شكر + تقييم
                </a>
                <button class="btn btn-outline-dark btn-lg py-3 pos-btn" onclick="window.print()">
                    <i class="bi bi-printer me-2"></i> طباعة ملخص داخلي
                </a>
                <a href="{{ route('pos.dashboard') }}" class="btn btn-primary btn-lg py-3 pos-btn">
                    <i class="bi bi-house me-2"></i> العودة للرئيسية
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Printable Receipt (Hidden from screen) -->
<div id="receipt-print-area" class="d-none d-print-block" style="width: 80mm; font-family: 'Cairo', sans-serif; direction: rtl; text-align: right;">
    <div style="text-align: center; border-bottom: 1px dashed #000; padding-bottom: 10px; margin-bottom: 10px;">
        <h4 style="margin: 0;">Dayra Space</h4>
        <small>*** نسخة داخلية - ليست فاتورة ***</small>
    </div>

    <div style="font-size: 14px; margin-bottom: 10px;">
        <div>جلسة #{{ $session->id }}</div>
        <div>التاريخ: {{ $session->closed_at->format('Y-m-d H:i') }}</div>
        <div>الموظف: {{ auth()->user()->name }}</div>
    </div>

    <div style="border-bottom: 1px dashed #000; margin-bottom: 10px; padding-bottom: 5px;">
        <div>العميل: {{ $session->customer->name }}</div>
        <div>الغرف: @foreach($session->segments->pluck('room.name')->unique() as $name) {{ $name }} @endforeach</div>
        <div>الوقت: {{ $session->total_minutes }} دق (محسوب {{ $session->billable_minutes }})</div>
    </div>

    <div style="font-size: 14px;">
        <div class="d-flex justify-content-between">
            <span>تكلفة الوقت:</span>
            <span>{{ number_format($session->time_cost, 2) }}ج</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>المنتجات:</span>
            <span>{{ number_format($session->products_cost, 2) }}ج</span>
        </div>
        @if($session->member_discount_amount > 0)
            <div class="d-flex justify-content-between">
                <span>خصم عضوية:</span>
                <span>-{{ number_format($session->member_discount_amount, 2) }}ج</span>
            </div>
        @endif
        @if($session->manual_discount_amount > 0)
            <div class="d-flex justify-content-between">
                <span>خصم يدوي:</span>
                <span>-{{ number_format($session->manual_discount_amount, 2) }}ج</span>
            </div>
        @endif
        @if($session->coupon_discount_amount > 0)
            <div class="d-flex justify-content-between">
                <span>كوبون:</span>
                <span>-{{ number_format($session->coupon_discount_amount, 2) }}ج</span>
            </div>
        @endif
        @if($session->points_discount_amount > 0)
            <div class="d-flex justify-content-between">
                <span>نقاط:</span>
                <span>-{{ number_format($session->points_discount_amount, 2) }}ج</span>
            </div>
        @endif
        <div class="d-flex justify-content-between fw-bold" style="font-size: 18px; margin-top: 5px; border-top: 1px solid #000; padding-top: 5px;">
            <span>الإجمالي:</span>
            <span>{{ number_format($session->total, 2) }} ج.م</span>
        </div>
        <div class="d-flex justify-content-between mt-1">
            <span>الدفع:</span>
            <span>{{ $session->payments->last()->method ?? '---' }}</span>
        </div>
    </div>

    <div style="text-align: center; margin-top: 20px; font-size: 12px; border-top: 1px dashed #000; padding-top: 10px;">
        <p>شكراً لزيارتكم!</p>
        <p>*** نسخة داخلية ***</p>
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    #receipt-print-area, #receipt-print-area * {
        visibility: visible;
    }
    #receipt-print-area {
        position: absolute;
        left: 0;
        top: 0;
        margin: 0;
        padding: 0;
        width: 100%;
    }
    @page {
        size: 80mm auto;
        margin: 0;
    }
}
</style>
@endsection
