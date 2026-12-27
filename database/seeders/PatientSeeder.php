<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds for Patients.
     */
    public function run(): void
    {
        $patientUser = User::firstOrNew([
            'email' => 'patient@hospital.com',
        ]);

        $patientUser->name = 'محمود حسن (مريض)';
        $patientUser->password = Hash::make('123');
        $patientUser->role = 'patient';
        $patientUser->status = true;
        $patientUser->must_change_password = false;
        $patientUser->email_verified_at = now();

        if (blank($patientUser->phone)) {
            $patientUser->phone = User::factory()->make()->phone;
        }

        $patientUser->save();

        if (! $patientUser->hasRole('patient')) {
            $patientUser->assignRole('patient');
        }

        Patient::firstOrCreate(
            ['user_id' => $patientUser->id],
            [
                'national_id' => '29501011234567',
                'gender' => 'male',
                'date_of_birth' => '1995-01-01',
                'blood_type' => 'O+',
                'ar' => [
                    'name' => 'محمود حسن',
                    'city' => 'القاهرة',
                ],
                'en' => [
                    'name' => 'Mahmoud Hassan',
                    'city' => 'Cairo',
                ],
            ]
        );
    }
}