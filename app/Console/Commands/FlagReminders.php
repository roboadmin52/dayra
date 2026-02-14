<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;

class FlagReminders extends Command
{
    protected $signature = 'booking:flag-reminders';
    protected $description = 'Find confirmed bookings starting in next 2 hours and flag them for reminder';

    public function handle()
    {
        $bookings = Booking::where('status', 'confirmed')
            ->whereBetween('start_time', [now(), now()->addHours(2)])
            ->whereNull('reminder_flagged_at')
            ->get();

        foreach ($bookings as $booking) {
            $booking->reminder_flagged_at = now();
            $booking->save();
            $this->info("Booking #{$booking->id} flagged for reminder.");
        }
    }
}
