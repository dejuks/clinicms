<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::insert([

            [
                'name' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'cashier',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'doctor',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'nurse',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'laboratory',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'pharmacy',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
