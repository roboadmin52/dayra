@extends('emails.layout')

@section('content')
<h2 style="color: #42B7B0;">تم تأكيد حجزك ✓</h2>
<p>أهلاً {{ $booking->customer->name }}،</p>
<p>يسعدنا إبلاغك بأنه تم تأكيد حجزك في Dayra Space. نحن بانتظارك!</p>

<div style="background: #f4f4f4; padding: 15px; border-radius: 5px;">
    <p><strong>الغرفة:</strong> {{ $booking->room->name }}</p>
    <p><strong>التاريخ:</strong> {{ $booking->start_time->format('Y-m-d') }}</p>
    <p><strong>الوقت:</strong> من {{ $booking->start_time->format('H:i') }} إلى {{ $booking->end_time->format('H:i') }}</p>
    <p><strong>عدد الأفراد:</strong> {{ $booking->party_size }}</p>
</div>

<div style="text-align: center;">
    <p>يرجى إظهار كود QR التالي عند وصولك:</p>
    <img src="{{ $booking->customer->qrImageUrl() }}" alt="QR Code" style="max-width: 150px;">
    <br>
    <a href="{{ $booking->customer->qrImageUrl() }}" class="btn" style="background-color: #42B7B0;">في انتظارك! 🎉</a>
</div>
@endsection
