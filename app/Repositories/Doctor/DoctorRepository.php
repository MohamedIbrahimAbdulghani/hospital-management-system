<?php

namespace App\Repositories\Doctor;

use App\Models\Doctor;
use Illuminate\Support\Facades\Auth;

class DoctorRepository implements DoctorRepositoryInterface
{
    public function index()
    {
        $doctor = Doctor::where('user_id', Auth::id())
            ->with(['translations', 'user', 'section.translations', 'appointments.translations'])
            ->first();

        return view('Dashboard.Doctor.dashboard', compact('doctor'));
    }
}
