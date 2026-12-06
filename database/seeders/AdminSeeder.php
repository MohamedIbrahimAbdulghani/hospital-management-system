<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds for Super Admin.
     */
    public function run(): void
    {
        // Generate phone number using UserFactory
        $phone = User::factory()->make()->phone;

        $admin = User::firstOrCreate(
            ['email' => 'mohamedibrahimabdulghani@gmail.com'],
            [
                'name' => 'Mohamed Ibrahim Abdulghani',
                'phone' => $phone,
                'password' => Hash::make('123'),
                'role' => 'admin',
                'status' => true,
                'must_change_password' => false,
                'email_verified_at' => now(),
            ]
        );

        if (! $admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }
    }
}