<?php

namespace App\Services;

class WhatsAppService
{
    public function generateLink($phone, $message): string
    {
        // Clean phone: remove spaces, dashes
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);

        // if starts with '0' -> remove leading 0, add '2' prefix (Egypt)
        if (str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '2' . substr($cleanPhone, 1);
        }

        $encodedMessage = urlencode($message);

        return "https://wa.me/{$cleanPhone}?text={$encodedMessage}";
    }

    public function bookingConfirmationRequest($booking): string
    {
        $name = $booking->customer->name;
        $room = $booking->room->name;
        $date = $booking->start_time->format('Y-m-d');
        $start = $booking->start_time->format('H:i');
        $end = $booking->end_time->format('H:i');
        $size = $booking->party_size;
        $qrUrl = $booking->customer->qrImageUrl();

        $message = "أهلاً {$name} 👋 تم استلام طلب حجزك في Dayra Space ✨\n\n"
                 . "📍 الغرفة: {$room}\n"
                 . "📅 التاريخ: {$date}\n"
                 . "🕐 من {$start} إلى {$end}\n"
                 . "👥 عدد الأفراد: {$size}\n\n"
                 . "🔗 كود QR الخاص بك: {$qrUrl}\n\n"
                 . "نرجو تأكيد الحجز بالرد ✅ شكراً لاختيارك Dayra Space 💙";

        return $this->generateLink($booking->customer->phone, $message);
    }

    public function bookingConfirmed($booking): string
    {
        $name = $booking->customer->name;
        $room = $booking->room->name;
        $date = $booking->start_time->format('Y-m-d');
        $start = $booking->start_time->format('H:i');
        $end = $booking->end_time->format('H:i');
        $size = $booking->party_size;
        $qrUrl = $booking->customer->qrImageUrl();

        $message = "أهلاً {$name} 👋 تم تأكيد حجزك في Dayra Space ✅\n\n"
                 . "📍 {$room}\n"
                 . "📅 {$date} | 🕐 {$start} → {$end}\n"
                 . "👥 {$size} أفراد\n\n"
                 . "🔗 QR (أظهره عند الوصول): {$qrUrl}\n\n"
                 . "في انتظارك! 🎉";

        return $this->generateLink($booking->customer->phone, $message);
    }

    public function bookingReminder($booking): string
    {
        $name = $booking->customer->name;
        $room = $booking->room->name;
        $start = $booking->start_time->format('H:i');
        $qrUrl = $booking->customer->qrImageUrl();

        $message = "مرحباً {$name} 👋 تذكير بحجزك اليوم في Dayra Space 🕐\n"
                 . "📍 {$room} الساعة {$start}\n"
                 . "🔗 QR: {$qrUrl}\n"
                 . "نراك قريباً! 😊";

        return $this->generateLink($booking->customer->phone, $message);
    }

    public function thankYouWithFeedback($session, $feedbackUrl): string
    {
        $name = $session->customer->name;
        $message = "شكراً لزيارتك Dayra Space يا {$name}! 🙏✨ نتمنى تكون قضيت وقت حلو 💙\n"
                 . "رأيك يهمنا جداً:\n"
                 . "🔗 {$feedbackUrl}\n"
                 . "شكراً لك! 🌟";

        return $this->generateLink($session->customer->phone, $message);
    }
}
