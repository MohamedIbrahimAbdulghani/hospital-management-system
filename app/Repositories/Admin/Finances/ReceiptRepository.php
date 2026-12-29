<?php


namespace App\Repositories\Admin\Finances;

use App\Models\FundAccount;
use App\Models\Patient;
use App\Models\PatientAccount;
use App\Models\ReceiptAccount;
use Illuminate\Support\Facades\DB;

class ReceiptRepository implements ReceiptRepositoryInterface {
    public function index()
    {
        // Eager load patients
        $receipts = ReceiptAccount::with('patients')->latest()->get();
        return view('Dashboard.Admin.Receipts.index', compact('receipts'));
    }

    public function create()
    {
        $patients = Patient::all();

        $balances = $this->patientBalances();

        return view('Dashboard.Admin.Receipts.create', compact('patients', 'balances'));
    }

    public function show($id)
    {
        $receipt = ReceiptAccount::findOrfail($id);

        return view('Dashboard.Admin.Receipts.print', compact('receipt'));
    }


    public function store($request)
    {
        DB::beginTransaction();
        try {

            // store receipt_accounts
            $receipt_accounts = new ReceiptAccount();
            $receipt_accounts->date =date('Y-m-d');
            $receipt_accounts->patient_id = $request->patient_id;
            $receipt_accounts->amount = $request->amount;
            $receipt_accounts->description = $request->description ?? '';
            $receipt_accounts->save();

            // store fund_accounts
            $fund_accounts = new FundAccount();
            $fund_accounts->date =date('Y-m-d');
            $fund_accounts->receipt_id = $receipt_accounts->id;
            $fund_accounts->debit = $request->amount;
            $fund_accounts->credit = 0.00;
            $fund_accounts->save();

            // store patient_accounts
            $patient_accounts = new PatientAccount();
            $patient_accounts->date =date('Y-m-d');
            $patient_accounts->patient_id = $request->patient_id;
            $patient_accounts->receipt_id = $receipt_accounts->id;
            $patient_accounts->debit = 0.00;
            $patient_accounts->credit =$request->amount;
            $patient_accounts->save();

            DB::commit();
            flash(trans('receipts.add_success'))->success();
            return redirect()->route('admin.receipts.index');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function edit($id)
    {
        $receipt_accounts = ReceiptAccount::findOrFail($id);
        $patients = Patient::all();
        $balances = $this->patientBalances();

        return view('Dashboard.Admin.Receipts.edit', compact('receipt_accounts', 'patients', 'balances'));
    }

    public function update($request)
    {
        DB::beginTransaction();
        try {
            // Update the receipt
            $receipt = ReceiptAccount::findOrFail($request->id);
            $receipt->patient_id = $request->patient_id;
            $receipt->amount = $request->amount;
            $receipt->description = $request->description ?? '';
            $receipt->save();

            // Keep fund and patient accounts in sync
            FundAccount::where('receipt_id', $receipt->id)
                ->update(['debit' => $request->amount]);

            PatientAccount::where('receipt_id', $receipt->id)
                ->update(['patient_id' => $request->patient_id, 'credit' => $request->amount]);

            DB::commit();
            flash(trans('receipts.update_success'))->success();
            return redirect()->route('admin.receipts.index');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $receipt = ReceiptAccount::findOrFail($id);

            // Delete related account entries first
            FundAccount::where('receipt_id', $receipt->id)->delete();
            PatientAccount::where('receipt_id', $receipt->id)->delete();
            $receipt->delete();

            DB::commit();
            flash(trans('receipts.delete_success'))->success();
            return redirect()->route('admin.receipts.index');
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
