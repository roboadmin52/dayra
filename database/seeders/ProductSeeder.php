<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['category_id' => 1, 'name' => 'قهوة تركي', 'price' => 25, 'stock' => 50, 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 1, 'name' => 'شاي أخضر', 'price' => 15, 'stock' => 40, 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 1, 'name' => 'نسكافيه', 'price' => 20, 'stock' => 30, 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 1, 'name' => 'شوكولاتة ساخنة', 'price' => 30, 'stock' => 20, 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 2, 'name' => 'عصير برتقال', 'price' => 25, 'stock' => 25, 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 2, 'name' => 'مياه معدنية', 'price' => 10, 'stock' => 100, 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 3, 'name' => 'كوكيز', 'price' => 20, 'stock' => 40, 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 3, 'name' => 'كرواسون', 'price' => 25, 'stock' => 30, 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('products')->insert($products);
    }
}
