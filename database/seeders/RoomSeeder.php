<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rooms = [
            [
                'name' => 'غرفة النيل',
                'price_per_hour' => 100,
                'capacity_soft' => 6,
                'capacity_hard' => 8,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'غرفة الأهرام',
                'price_per_hour' => 80,
                'capacity_soft' => 4,
                'capacity_hard' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'غرفة الواحة',
                'price_per_hour' => 120,
                'capacity_soft' => 8,
                'capacity_hard' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'القاعة الرئيسية',
                'price_per_hour' => 60,
                'capacity_soft' => 15,
                'capacity_hard' => 20,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('rooms')->insert($rooms);
    }
}
