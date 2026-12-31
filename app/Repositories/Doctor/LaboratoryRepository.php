<?php

namespace App\Repositories\Doctor;

use App\Models\Doctor;
use App\Models\Laboratory;
use Illuminate\Support\Facades\Auth;

class LaboratoryRepository implements LaboratoryRepositoryInterface
{
    public function store($request)
    {
        try {
            Laboratory::create([
                'description' => $request->description,
                'invoice_id'  => $request->invoice_id,
                'patient_id'  => $request->patient_id,
                'doctor_id'   => $request->doctor_id,
            ]);

            flash(__('invoices.saved'))->success();

            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update($request, $id)
    {
        try {
            $laboratory = Laboratory::findOrFail($id);
            $doctor = Doctor::where('user_id', Auth::id())->first();

            // السماح بالتعديل فقط للطبيب صاحب طلب المختبر
            if (! $doctor || $laboratory->doctor_id !== $doctor->id) {
                flash(__('invoices.not_authorized_lab'))->error();

                return redirect()->back();
            }

            $laboratory->update([
                'description' => $request->description,
            ]);

            flash(__('invoices.updated'))->success();

            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        try {
            $laboratory = Laboratory::findOrFail($id);
            $doctor = Doctor::where('user_id', Auth::id())->first();

            // السماح بالحذف فقط للطبيب صاحب طلب المختبر
            if (! $doctor || $laboratory->doctor_id !== $doctor->id) {
                flash(__('invoices.not_authorized_lab'))->error();

                return redirect()->back();
            }

            $laboratory->delete();

            flash(__('invoices.deleted'))->success();

            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
