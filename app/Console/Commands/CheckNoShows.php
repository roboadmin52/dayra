<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;
use App\Models\LoyaltySetting;
use App\Services\AuditService;

class CheckNoShows extends Command
{
    protected $signature = 'booking:check-no-shows';
    protected $description = 'Find bookings where status IN (pending, confirmed) AND start_time < now() - 30 minutes and mark as no_show';

    public function handle()
    {
        $bookings = Booking::whereIn('status', ['pending', 'confirmed'])
            ->where('start_time', '<', now()->subMinutes(30))
            ->get();

        foreach ($bookings as $booking) {
            $booking->status = 'no_show';
            $booking->save();

            $customer = $booking->customer;
            $customer->no_show_count++;
            $customer->save();

            // Auto-blacklist check
            $threshold = (int) LoyaltySetting::get('auto_blacklist_no_show_count', 3);
            if ($customer->no_show_count >= $threshold && !$customer->is_blacklisted) {
                $customer->is_blacklisted = true;
                $customer->blacklist_reason = "حظر تلقائي: {$customer->no_show_count} مرات عدم حضور";
                $customer->blacklisted_at = now();
                $customer->save();

                AuditService::log(null, 'customer_auto_blacklisted', 'customer', $customer->id, [
                    'no_show_count' => $customer->no_show_count,
                    'booking_id' => $booking->id
                ]);
            }

            AuditService::log(null, 'booking_no_show', 'booking', $booking->id, [
                'customer_id' => $customer->id
            ]);

            $this->info("Booking #{$booking->id} marked as no_show.");
        }
    }
}
