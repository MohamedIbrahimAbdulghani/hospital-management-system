<?php


namespace App\Repositories\Admin\Finances;

use App\Models\FundAccount;
use App\Models\Patient;
use App\Models\PatientAccount;
use App\Models\PaymentAccount;
use App\Repositories\Admin\Finances\PaymentRepositoryInterface;
use Illuminate\Support\Facades\DB;

class PaymentRepository implements PaymentRepositoryInterface {
    public function index()
    {
        // Eager load patients
        $payments = PaymentAccount::with('patients')->latest()->get();
        return view('Dashboard.Admin.Payments.index', compact('payments'));
    }

    public function create()
    {
        $patients = Patient::all();

        $balances = $this->patientBalances();

        return view('Dashboard.Admin.Payments.create', compact('patients', 'balances'));
    }

    public function show($id)
    {
        $payment = PaymentAccount::findOrfail($id);

        return view('Dashboard.Admin.Payments.print', compact('payment'));
    }

    public function store($request)
    {
        DB::beginTransaction();
        try {

            // store payment_accounts
            $payment_accounts = new PaymentAccount();
            $payment_accounts->date =date('Y-m-d');
            $payment_accounts->patient_id = $request->patient_id;
            $payment_accounts->amount = $request->amount;
            $payment_accounts->description = $request->description ?? '';
            $payment_accounts->save();

            // store fund_accounts
            $fund_accounts = new FundAccount();
            $fund_accounts->date =date('Y-m-d');
            $fund_accounts->payment_id = $payment_accounts->id;
            $fund_accounts->debit = 0.00;
            $fund_accounts->credit = $request->amount; // cash out
            $fund_accounts->save();

            // store patient_accounts
            $patient_accounts = new PatientAccount();
            $patient_accounts->date =date('Y-m-d');
            $patient_accounts->patient_id = $request->patient_id;
            $patient_accounts->payment_id = $payment_accounts->id;
            $patient_accounts->debit = $request->amount;
            $patient_accounts->credit = 0.00;
            $patient_accounts->save();

            DB::commit();
            flash(trans('payments.add_success'))->success();
            return redirect()->route('admin.payments.index');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function edit($id)
    {
        $payment_accounts = PaymentAccount::findOrFail($id);
        $patients = Patient::all();
        $balances = $this->patientBalances();

        return view('Dashboard.Admin.Payments.edit', compact('payment_accounts', 'patients', 'balances'));
    }

    public function update($request)
    {
        DB::beginTransaction();
        try {
            // Update the payment
            $payment = PaymentAccount::findOrFail($request->id);
            $payment->patient_id = $request->patient_id;
            $payment->amount = $request->amount;
            $payment->description = $request->description ?? '';
            $payment->save();

            // Keep fund and patient accounts in sync
            FundAccount::where('payment_id', $payment->id)
                ->update(['credit' => $request->amount]);

            PatientAccount::where('payment_id', $payment->id)
                ->update(['patient_id' => $request->patient_id, 'debit' => $request->amount]);

            DB::commit();
            flash(trans('payments.update_success'))->success();
            return redirect()->route('admin.payments.index');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $payment = PaymentAccount::findOrFail($id);

            // Delete related account entries first
            FundAccount::where('payment_id', $payment->id)->delete();
            PatientAccount::where('payment_id', $payment->id)->delete();
            $payment->delete();

            DB::commit();
            flash(trans('payments.delete_success'))->success();
            return redirect()->route('admin.payments.index');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    // Remaining balance per patient (debit - credit)
    private function patientBalances()
    {
        return PatientAccount::selectRaw('patient_id, SUM(debit) - SUM(credit) as balance')
            ->groupBy('patient_id')
            ->pluck('balance', 'patient_id');
    }
}