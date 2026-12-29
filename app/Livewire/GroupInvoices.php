<?php

namespace App\Livewire;

use App\Http\Requests\StoreGroupInvoiceRequest;
use App\Models\Doctor;
use App\Models\FundAccount;
use App\Models\Group;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\PatientAccount;
use App\Models\SiteSetting;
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
        $this->save(new Invoice([
            'invoice_date' => date('Y-m-d'),
            'invoice_status' => 1, // 1 = تحت الإجراء، 2 = مراجعة، 3 = مكتملة
        ]));
        $this->done('success', __('invoices.saved'));
    }

    public function edit($id)
    {
        // 2 = فاتورة مجموعة
        $invoice = Invoice::where('invoice_type', 2)->findOrFail($id);

        $this->fill($invoice->only('patient_id', 'doctor_id', 'group_id', 'price', 'discount_value', 'tax_rate'));
        $this->type = $invoice->payment_type;
        $this->get_section();
        $this->invoice_id = $id;
        $this->showTable = false;
        $this->updateMode = true;
    }

    public function update()
    {
        // 2 = فاتورة مجموعة
        $this->save(Invoice::where('invoice_type', 2)->findOrFail($this->invoice_id));
        $this->done('info', __('invoices.updated'));
    }

    // الحفظ المشترك بين الإضافة والتعديل
    private function save(Invoice $invoice)
    {
        $this->check();

        DB::transaction(function () use ($invoice) {
            $tax_value = ($this->price - $this->discount_value) * $this->tax_rate / 100;

            $invoice->fill([
                'invoice_type' => 2, // 1 = فاتورة مفردة، 2 = فاتورة مجموعة
                'patient_id' => $this->patient_id,
                'doctor_id' => $this->doctor_id,
                'section_id' => $this->section_id,
                'service_id' => null,
                'group_id' => $this->group_id,
                'price' => $this->price,
                'discount_value' => $this->discount_value,
                'tax_rate' => $this->tax_rate,
                'tax_value' => $tax_value,
                'total_with_tax' => $this->price - $this->discount_value + $tax_value,
                'payment_type' => $this->type, // 1 = نقدي، 2 = آجل
            ])->save();

            // 1 = نقدي: الصندوق
            if ($this->type == 1) {
                $fund = FundAccount::firstOrNew(['invoice_id' => $invoice->id]);
                $fund->date = $invoice->invoice_date;
                $fund->debit = $invoice->total_with_tax;
                $fund->credit = 0;
                $fund->save();

                PatientAccount::where('invoice_id', $invoice->id)->delete();
            } else {
                // 2 = آجل: حساب المريض
                $account = PatientAccount::firstOrNew(['invoice_id' => $invoice->id]);
                $account->date = $invoice->invoice_date;
                $account->patient_id = $invoice->patient_id;
                $account->debit = $invoice->total_with_tax;
                $account->credit = 0;
                $account->save();

                FundAccount::where('invoice_id', $invoice->id)->delete();
            }
        });
    }

    public function delete()
    {
        // 2 = فاتورة مجموعة
        Invoice::where('invoice_type', 2)->findOrFail($this->delete_id)->delete();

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

        $settings = (object) [
            'hospital_address' => app()->getLocale() === 'ar'
                ? SiteSetting::get('hospital_address_ar', __('print.address'))
                : SiteSetting::get('hospital_address_en', __('print.address')),
            'hotline_phone' => SiteSetting::get('hotline_phone', '16000'),
            'hospital_email' => SiteSetting::get('hospital_email', 'support@hospital.com'),
        ];

        return view('livewire.group_invoices.group-invoices', [
            // 2 = فواتير المجموعات فقط
            'group_invoices' => Invoice::where('invoice_type', 2)
                ->with('group', 'patient', 'doctor', 'section')
                ->get(),
            'patients' => Patient::all(),
            'doctors' => Doctor::all(),
            'groups' => Group::all(),
            'sub_total' => $subTotal,
            'tax_value' => $subTotal * (float) $this->tax_rate / 100,
            'settings' => $settings,
        ]);
    }
}
