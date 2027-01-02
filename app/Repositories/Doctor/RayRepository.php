<?php

namespace App\Repositories\Doctor;

use App\Models\Doctor;
use App\Models\Ray;
use Illuminate\Support\Facades\Auth;

class RayRepository implements RayRepositoryInterface
{
    public function store($request)
    {
        try {
            Ray::create([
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

    public function show($id)
    {
        $ray = Ray::with(['patient', 'doctor', 'employee.user', 'images'])->findOrFail($id);

        return view('Dashboard.Doctor.Invoices.Rays.view_rays', compact('ray'));
    }

    public function update($request, $id)
    {
        try {
            $ray = Ray::findOrFail($id);
            $doctor = Doctor::where('user_id', Auth::id())->first();

            // السماح بالتعديل فقط للطبيب صاحب طلب الأشعة
            if (! $doctor || $ray->doctor_id !== $doctor->id) {
                flash(__('invoices.not_authorized_ray'))->error();

                return redirect()->back();
            }

            $ray->update([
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
            $ray = Ray::findOrFail($id);
            $doctor = Doctor::where('user_id', Auth::id())->first();

            // السماح بالحذف فقط للطبيب صاحب طلب الأشعة
            if (! $doctor || $ray->doctor_id !== $doctor->id) {
                flash(__('invoices.not_authorized_ray'))->error();

                return redirect()->back();
            }

            $ray->delete();

            flash(__('invoices.deleted'))->success();

            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
