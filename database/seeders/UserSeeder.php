<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Role::where('name', 'admin')->first();
        $doctor = Role::where('name', 'doctor')->first();
        $nurse = Role::where('name', 'nurse')->first();
        $lab = Role::where('name', 'laboratory')->first();
        $pharmacy = Role::where('name', 'pharmacy')->first();
        $cashier = Role::where('name', 'cashier')->first();

        User::insert([

            [
                'role_id' => $admin->id,
                'first_name' => 'System',
                'last_name' => 'Admin',
                'email' => 'admin@hospital.com',
                'phone' => '0911111111',
                'gender' => 'Male',
                'username' => 'admin',
                'password' => Hash::make('123456'),
                'status' => true,
                'last_login' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'role_id' => $doctor->id,
                'first_name' => 'Doctor',
                'last_name' => 'One',
                'email' => 'doctor@hospital.com',
                'phone' => '0922222222',
                'gender' => 'Male',
                'username' => 'doctor',
                'password' => Hash::make('123456'),
                'status' => true,
                'last_login' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'role_id' => $nurse->id,
                'first_name' => 'Nurse',
                'last_name' => 'One',
                'email' => 'nurse@hospital.com',
                'phone' => '0933333333',
                'gender' => 'Female',
                'username' => 'nurse',
                'password' => Hash::make('123456'),
                'status' => true,
                'last_login' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'role_id' => $lab->id,
                'first_name' => 'Lab',
                'last_name' => 'Tech',
                'email' => 'lab@hospital.com',
                'phone' => '0944444444',
                'gender' => 'Male',
                'username' => 'lab',
                'password' => Hash::make('123456'),
                'status' => true,
                'last_login' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'role_id' => $pharmacy->id,
                'first_name' => 'Pharmacy',
                'last_name' => 'Staff',
                'email' => 'pharmacy@hospital.com',
                'phone' => '0955555555',
                'gender' => 'Female',
                'username' => 'pharmacy',
                'password' => Hash::make('123456'),
                'status' => true,
                'last_login' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'role_id' => $cashier->id,
                'first_name' => 'Cashier',
                'last_name' => 'One',
                'email' => 'cashier@hospital.com',
                'phone' => '0966666666',
                'gender' => 'Male',
                'username' => 'cashier',
                'password' => Hash::make('123456'),
                'status' => true,
                'last_login' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
