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

        return view('Dashboard.Doctor.Invoices.index', compact('invoices'));
    }

    public function reviewInvoices()
    {
        // 2 = مراجعة
        $invoices = $this->getDoctorInvoicesByStatus(2);

        return view('Dashboard.Doctor.Invoices.index', [
            'invoices' => $invoices,
            'showReviewDate' => true,
        ]);
    }

    public function completedInvoices()
    {
        // 3 = مكتملة
        $invoices = $this->getDoctorInvoicesByStatus(3);

        return view('Dashboard.Doctor.Invoices.index', compact('invoices'));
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
            ->withCount('rays')
            ->latest()
            ->get();
    }
}
