<?php

namespace Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Staff::updateOrCreate(
            ['email' => 'admin@dayra.com'],
            [
                'name' => 'مدير النظام',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'pin_hash' => Hash::make('1234'),
                'is_active' => true,
            ]
        );

        Staff::updateOrCreate(
            ['email' => 'reception@dayra.com'],
            [
                'name' => 'محمد الموظف',
                'password' => Hash::make('password'),
                'role' => 'receptionist',
                'pin_hash' => Hash::make('5678'),
                'is_active' => true,
            ]
        );
    }
}
