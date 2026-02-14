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
        Staff::create([
            'name' => 'مدير النظام',
            'email' => 'admin@dayra.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'pin_hash' => Hash::make('1234'),
            'is_active' => true,
        ]);

        Staff::create([
            'name' => 'محمد الموظف',
            'email' => 'reception@dayra.com',
            'password' => Hash::make('password'),
            'role' => 'receptionist',
            'pin_hash' => Hash::make('5678'),
            'is_active' => true,
        ]);
    }
}
