<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExpenseCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'مشروبات ومأكولات',
            'إيجار',
            'مرافق',
            'إنترنت واتصالات',
            'صيانة',
            'مستلزمات',
            'رواتب',
            'تسويق وإعلان',
            'أخرى'
        ];

        foreach ($categories as $index => $name) {
            DB::table('expense_categories')->insert([
                'name' => $name,
                'sort_order' => $index + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
