<?php

namespace App\Http\Controllers\Dashboard\Doctor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DoctorController extends Controller
{
    public function index(): View
    {
        $doctor = Auth::user()
            ->doctor()
            ->with(['translations', 'user', 'section.translations', 'appointments.translations'])
            ->first();

        return view('Dashboard.Doctor.dashboard', compact('doctor'));
    }
}
