<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'مشروبات ساخنة', 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'مشروبات باردة', 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'سناكس', 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('product_categories')->insert($categories);
    }
}
