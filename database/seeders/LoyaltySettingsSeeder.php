<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LoyaltySettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            'points_per_amount' => '10',
            'amount_per_point_redeem' => '0.10',
            'points_expiry_months' => '6',
            'min_redeem_points' => '50',
            'auto_blacklist_no_show_count' => '3',
            'earning_enabled' => 'true',
            'redemption_enabled' => 'true',
        ];

        foreach ($settings as $key => $value) {
            DB::table('loyalty_settings')->insert([
                'key' => $key,
                'value' => $value,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
