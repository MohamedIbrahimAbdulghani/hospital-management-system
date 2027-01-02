<?php

namespace App\Repositories\Doctor;

use App\Models\Doctor;
use App\Models\Invoice;
use Illuminate\Support\Facades\Auth;

class DoctorInvoiceRepository implements DoctorInvoiceRepositoryInterface
{
    public function index()
    {
        // 1 = تحت الإجراء
        $invoices = $this->getDoctorInvoicesByStatus(1);

        return view('Dashboard.Doctor.Invoices.index', [
            'invoices' => $invoices,
            'pageTitle' => __('main-sidebar.examinations_list'),
        ]);
    }

    public function reviewInvoices()
    {
        // 2 = مراجعة
        $invoices = $this->getDoctorInvoicesByStatus(2);

        return view('Dashboard.Doctor.Invoices.index', [
            'invoices' => $invoices,
            'showReviewDate' => true,
            'pageTitle' => __('main-sidebar.reviews_list'),
        ]);
    }

    public function completedInvoices()
    {
        // 3 = مكتملة
        $invoices = $this->getDoctorInvoicesByStatus(3);

        return view('Dashboard.Doctor.Invoices.index', [
            'invoices' => $invoices,
            'pageTitle' => __('main-sidebar.completed_examinations'),
        ]);
    }

    private function getDoctorInvoicesByStatus(int $status)
    {
        $doctor = Doctor::where('user_id', Auth::id())->first();

        if (! $doctor) {
            return collect();
        }

        return Invoice::where('doctor_id', $doctor->id)
            ->where('invoice_status', $status)
            ->with(['patient', 'service', 'group', 'section', 'latestDiagnostic'])
            ->withCount(['rays', 'laboratories'])
            ->latest()
            ->get();
    }
}
