<?php

namespace App\Livewire;

use App\Http\Requests\StoreGroupInvoiceRequest;
use App\Models\Doctor;
use App\Models\FundAccount;
use App\Models\Group;
use App\Models\GroupInvoice;
use App\Models\Patient;
use App\Models\PatientAccount;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class GroupInvoices extends Component
{
    public $patient_id, $doctor_id, $section_id, $section_name, $group_id, $type;
    public $price = 0, $discount_value = 0, $tax_rate = 0;
    public $invoice_id, $delete_id, $print_id, $locale;
    public $showTable = true;
    public $updateMode = false;

    // عشان اللغة ماتتغيرش
    public function mount()
    {
        $this->locale = app()->getLocale();
    }

    public function hydrate()
    {
        app()->setLocale($this->locale);
    }

    public function get_section()
    {
        $doctor = Doctor::find($this->doctor_id);
        $this->section_id = $doctor?->section_id;
        $this->section_name = $doctor?->section?->name;
    }

    // بيانات المجموعة المختارة
    public function get_price()
    {
        $group = Group::find($this->group_id);
        $this->price = $group?->total_before_discount ?? 0;
        $this->discount_value = $group?->discount_value ?? 0;
        $this->tax_rate = $group?->tax_rate ?? 0;
    }

    public function store()
    {
        $this->save(new GroupInvoice(['invoice_date' => date('Y-m-d')]));
        $this->done('success', __('invoices.saved'));
    }

    public function edit($id)
    {
        $invoice = GroupInvoice::findOrFail($id);

        $this->fill($invoice->only('patient_id', 'doctor_id', 'group_id', 'type', 'price', 'discount_value', 'tax_rate'));
        $this->get_section();
        $this->invoice_id = $id;
        $this->showTable = false;
        $this->updateMode = true;
    }

    public function update()
    {
        $this->save(GroupInvoice::findOrFail($this->invoice_id));
        $this->done('info', __('invoices.updated'));
    }

    // الحفظ المشترك بين الإضافة والتعديل
    private function save(GroupInvoice $invoice)
    {
        $this->check();

        DB::transaction(function () use ($invoice) {
            $tax_value = ($this->price - $this->discount_value) * $this->tax_rate / 100;

            $invoice->fill([
                'patient_id' => $this->patient_id,
                'doctor_id' => $this->doctor_id,
                'section_id' => $this->section_id,
                'group_id' => $this->group_id,
                'price' => $this->price,
                'discount_value' => $this->discount_value,
                'tax_rate' => $this->tax_rate,
                'tax_value' => $tax_value,
                'total_with_tax' => $this->price - $this->discount_value + $tax_value,
                'type' => $this->type,
            ])->save();

            if ($this->type == 1) {
                // نقدي: الصندوق
                $fund = FundAccount::firstOrNew(['group_invoice_id' => $invoice->id]);
                $fund->date = $invoice->invoice_date;
                $fund->debit = $invoice->total_with_tax;
                $fund->credit = 0;
                $fund->save();

                PatientAccount::where('group_invoice_id', $invoice->id)->delete();
            } else {
                // آجل: حساب المريض
                $account = PatientAccount::firstOrNew(['group_invoice_id' => $invoice->id]);
                $account->date = $invoice->invoice_date;
                $account->patient_id = $invoice->patient_id;
                $account->debit = $invoice->total_with_tax;
                $account->credit = 0;
                $account->save();

                FundAccount::where('group_invoice_id', $invoice->id)->delete();
            }
        });
    }

    public function delete()
    {
        GroupInvoice::findOrFail($this->delete_id)->delete();

        $this->done('danger', __('invoices.deleted'));
    }

    public function print($id)
    {
        $this->print_id = $id;
    }

    private function check()
    {
        $request = new StoreGroupInvoiceRequest();
        $this->validate($request->rules(), $request->messages(), $request->attributes());
    }

    private function done($type, $message)
    {
        session()->flash('alert', ['type' => $type, 'message' => $message]);

        $this->redirect(url($this->locale . '/admin/group-invoices'));
    }

    public function render()
    {
        $subTotal = (float) $this->price - (float) $this->discount_value;

        return view('livewire.group_invoices.group-invoices', [
            'group_invoices' => GroupInvoice::with('group', 'patient', 'doctor', 'section')->get(),
            'patients' => Patient::all(),
            'doctors' => Doctor::all(),
            'groups' => Group::all(),
            'sub_total' => $subTotal,
            'tax_value' => $subTotal * (float) $this->tax_rate / 100,
        ]);
    }
}
