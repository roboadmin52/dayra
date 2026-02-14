@extends('emails.layout')

@section('content')
<h2>تم استلام طلب حجزك</h2>
<p>أهلاً {{ $booking->customer->name }}،</p>
<p>لقد استلمنا طلب حجزك في Dayra Space. إليك تفاصيل الحجز:</p>

<div style="background: #f4f4f4; padding: 15px; border-radius: 5px;">
    <p><strong>الغرفة:</strong> {{ $booking->room->name }}</p>
    <p><strong>التاريخ:</strong> {{ $booking->start_time->format('Y-m-d') }}</p>
    <p><strong>الوقت:</strong> من {{ $booking->start_time->format('H:i') }} إلى {{ $booking->end_time->format('H:i') }}</p>
    <p><strong>عدد الأفراد:</strong> {{ $booking->party_size }}</p>
</div>

<p>سيتم التواصل معك قريباً لتأكيد الحجز.</p>

<div style="text-align: center;">
    <p>كود QR الخاص بك للوصول:</p>
    <img src="{{ $booking->customer->qrImageUrl() }}" alt="QR Code" style="max-width: 150px;">
    <br>
    <a href="{{ $booking->customer->qrImageUrl() }}" class="btn">عرض كود QR</a>
</div>
@endsection
