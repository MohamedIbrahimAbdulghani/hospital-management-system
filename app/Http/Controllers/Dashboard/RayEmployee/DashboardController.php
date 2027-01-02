<?php

namespace App\Http\Controllers\Dashboard\RayEmployee;

use App\Http\Controllers\Controller;
use App\Models\Ray;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_rays'     => Ray::count(),
            'pending_rays'   => Ray::where('case', 0)->count(), // 0 = تحت الإجراء
            'completed_rays' => Ray::where('case', 1)->count(), // 1 = مكتملة
        ];

        return view('Dashboard.RayEmployee.dashboard', compact('stats'));
    }
}
