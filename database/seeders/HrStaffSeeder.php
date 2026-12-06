<?php

namespace Database\Seeders;

use App\Models\HrStaff;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class HrStaffSeeder extends Seeder
{
    /**
     * Run the database seeds for HR Staff.
     */
    public function run(): void
    {
        $hrUser = User::firstOrNew([
            'email' => 'hr@hospital.com',
        ]);

        $hrUser->name = 'أيمن سعيد (مسؤول HR)';
        $hrUser->password = Hash::make('123');
        $hrUser->role = 'hr';
        $hrUser->status = true;
        $hrUser->must_change_password = false;
        $hrUser->email_verified_at = now();

        // Generate phone using UserFactory if missing
        if (blank($hrUser->phone)) {
            $hrUser->phone = User::factory()->make()->phone;
        }

        $hrUser->save();

        if (! $hrUser->hasRole('hr')) {
            $hrUser->assignRole('hr');
        }

        HrStaff::firstOrCreate(
            ['user_id' => $hrUser->id],
            [
                'employee_id' => 'HR-1001',
                'department' => 'الموارد البشرية والاستقبال',
                'job_title' => 'مدير شؤون الموظفين والمرضى',
                'hire_date' => now()->subYears(2),
            ]
        );
    }
}