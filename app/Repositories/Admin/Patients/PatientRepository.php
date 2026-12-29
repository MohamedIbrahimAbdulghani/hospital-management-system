<?php

namespace App\Repositories\Admin\Patients;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\PatientAccount;
use App\Models\ReceiptAccount;

class PatientRepository implements PatientRepositoryInterface {
    public function index()
    {
        $patients = Patient::all();
        return view('Dashboard.Admin.Patients.index', compact('patients'));
    }

    public function create()
    {
        return view('Dashboard.Admin.Patients.create' );
    }

    public function show($id) {
        $patient = Patient::findorfail($id);
        $single_invoices = Invoice::with(['service', 'group'])
            ->where('patient_id', $id)
            ->get();
        $receipt_accounts = ReceiptAccount::where('patient_id', $id)->get();
        $patient_accounts = PatientAccount::with(['invoice.service', 'invoice.group', 'receipt_account', 'payment_account'])
            ->where('patient_id', $id)
            ->where(function ($query) {
                $query->whereNotNull('invoice_id')
                    ->orWhereNotNull('receipt_id')
                    ->orWhereNotNull('payment_id');
            })
            ->get();
        return view('Dashboard.Admin.Patients.show', compact('patient', 'single_invoices', 'receipt_accounts', 'patient_accounts'));
    }

    public function store($request)
    {
        try {
            DB::transaction(function () use ($request) {
                // Login account
                $user = new User();
                $user->name = $request->name;
                $user->email = $request->email;
                $user->phone = $request->phone;
                $user->password = $request->phone;
                $user->role = 'patient';
                $user->status = 1;
                $user->must_change_password = 0;
                $user->save();

                $patients = new Patient();
                $patients->user_id = $user->id;
                $patients->national_id = $request->national_id;
                $patients->date_of_birth = $request->date_of_birth;
                $patients->gender = $request->gender;
                $patients->blood_type = $request->blood_type;
                $patients->marital_status = $request->marital_status;
                $patients->nationality = $request->nationality;
                $patients->emergency_contact_name = $request->emergency_contact_name;
                $patients->emergency_contact_phone = $request->emergency_contact_phone;
                $patients->emergency_contact_relation = $request->emergency_contact_relation;
                $patients->allergies = $request->allergies;
                $patients->chronic_diseases = $request->chronic_diseases;

                // Saved in the current locale by Astrotomic
                $patients->name = $request->name;
                $patients->city = $request->city;
                $patients->address = $request->address;
                $patients->save();
            });

            flash(trans('patients.add_success'))->success();
            return redirect()->route('admin.patients.index');
        }
        catch (\Exception $e) {
            flash($e->getMessage())->error()->important();
            return redirect()->back()->withInput();
        }
    }

    public function edit($id) {
        $patient = Patient::with(['user', 'translations'])->findOrFail($id);

        return view('Dashboard.Admin.Patients.edit', compact('patient'));
    }
    public function update($request)
    {
        try {
            DB::transaction(function () use ($request) {
                $patients = Patient::findOrFail($request->id);

                // Login account
                $user = $patients->user;
                $user->name = $request->name;
                $user->email = $request->email;
                $user->phone = $request->phone;
                $user->save();

                $patients->national_id = $request->national_id;
                $patients->date_of_birth = $request->date_of_birth;
                $patients->gender = $request->gender;
                $patients->blood_type = $request->blood_type;
                $patients->marital_status = $request->marital_status;
                $patients->nationality = $request->nationality;
                $patients->emergency_contact_name = $request->emergency_contact_name;
                $patients->emergency_contact_phone = $request->emergency_contact_phone;
                $patients->emergency_contact_relation = $request->emergency_contact_relation;
                $patients->allergies = $request->allergies;
                $patients->chronic_diseases = $request->chronic_diseases;

                // Updates the current locale only
                $patients->name = $request->name;
                $patients->city = $request->city;
                $patients->address = $request->address;
                $patients->save();
            });

            flash(trans('patients.edit_success'))->success();
            return redirect()->route('admin.patients.index');
        }
        catch (\Exception $e) {
            flash($e->getMessage())->error()->important();
            return redirect()->back()->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            // Deleting the user also removes the patient and translations (cascade)
            Patient::findOrFail($id)->user->delete();

            flash(trans('patients.delete_success'))->success();
            return redirect()->route('admin.patients.index');
        }
        catch (\Exception $e) {
            flash($e->getMessage())->error()->important();
            return redirect()->back();
        }
    }
}