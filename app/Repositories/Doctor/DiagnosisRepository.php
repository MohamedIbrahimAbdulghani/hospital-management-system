<?php

namespace App\Repositories\Doctor;

use App\Models\Diagnostic;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\Laboratory;
use App\Models\Patient;
use App\Models\Ray;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DiagnosisRepository implements DiagnosisRepositoryInterface
{
    public function store($request)
    {
        DB::beginTransaction();

        try {
            // حفظ التشخيص في جدول diagnostics
            Diagnostic::create([
                'date'       => date('Y-m-d'),
                'diagnosis'  => $request->diagnosis,
                'medicine'   => $request->medicine,
                'invoice_id' => $request->invoice_id,
                'patient_id' => $request->patient_id,
                'doctor_id'  => $request->doctor_id,
            ]);

            // تحديث حالة الفاتورة إلى مكتملة (3)
            $invoice = Invoice::findOrFail($request->invoice_id);
            $invoice->update(['invoice_status' => 3]);

            DB::commit();
            flash(__('invoices.saved'))->success();

            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function addReview($request)
    {
        DB::beginTransaction();

        try {
            // حفظ المراجعة في جدول diagnostics مع تاريخ المراجعة
            Diagnostic::create([
                'date'        => date('Y-m-d'),
                'diagnosis'   => $request->diagnosis,
                'medicine'    => $request->medicine,
                'review_date' => $request->review_date,
                'invoice_id'  => $request->invoice_id,
                'patient_id'  => $request->patient_id,
                'doctor_id'   => $request->doctor_id,
            ]);

            // تحديث حالة الفاتورة إلى مراجعة (2)
            $invoice = Invoice::findOrFail($request->invoice_id);
            $invoice->update(['invoice_status' => 2]);

            DB::commit();
            flash(__('invoices.saved'))->success();

            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $patient = Patient::findOrFail($id);
        $patient_records = Diagnostic::where('patient_id', $id)
            ->with(['doctor', 'invoice.service', 'invoice.group'])
            ->latest()
            ->get();
        $patient_rays = Ray::where('patient_id', $id)
            ->with('doctor')
            ->latest()
            ->get();
        $patient_laboratories = Laboratory::where('patient_id', $id)
            ->with('doctor')
            ->latest()
            ->get();
        $currentDoctor = Doctor::where('user_id', Auth::id())->first();

        return view('Dashboard.Doctor.Invoices.patient_details', compact(
            'patient',
            'patient_records',
            'patient_rays',
            'patient_laboratories',
            'currentDoctor'
        ));
    }
}
