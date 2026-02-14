<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Customer;
use App\Models\LoyaltySetting;
use App\Models\LoyaltyTransaction;
use App\Services\AuditService;

class ExpirePoints extends Command
{
    protected $signature = 'loyalty:expire-points';
    protected $description = 'Expire loyalty points for customers with no activity';

    public function handle()
    {
        $expiryMonths = (int) LoyaltySetting::get('points_expiry_months', 6);
        $threshold = now()->subMonths($expiryMonths);

        $customers = Customer::where('loyalty_points', '>', 0)
            ->where(function ($q) use ($threshold) {
                $q->where('points_last_activity_at', '<', $threshold)
                  ->orWhereNull('points_last_activity_at');
            })
            ->get();

        foreach ($customers as $customer) {
            $expiredPoints = $customer->loyalty_points;

            LoyaltyTransaction::create([
                'customer_id' => $customer->id,
                'type' => 'expired',
                'points' => -$expiredPoints,
                'balance_after' => 0,
                'description' => "انتهاء صلاحية النقاط لعدم النشاط ({$expiryMonths} أشهر)",
            ]);

            $customer->update([
                'loyalty_points' => 0,
                'points_last_activity_at' => now(),
            ]);

            AuditService::log(null, 'points_expired', 'customer', $customer->id, [
                'points' => $expiredPoints
            ]);

            $this->info("Expired {$expiredPoints} points for customer #{$customer->id}");
        }
    }
}
