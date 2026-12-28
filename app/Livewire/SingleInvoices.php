<?php

namespace App\Livewire;

use App\Http\Requests\StoreSingleInvoiceRequest;
use App\Models\Doctor;
use App\Models\FundAccount;
use App\Models\Patient;
use App\Models\PatientAccount;
use App\Models\Service;
use App\Models\SingleInvoice;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class SingleInvoices extends Component
{
    public $patient_id, $doctor_id, $section_id, $section_name, $service_id, $type;
    public $price = 0, $discount_value = 0, $tax_rate = 17;
    public $invoice_id, $delete_id, $locale;
    public $showTable = true;
    public $updateMode = false;
    public $print_id;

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

    public function get_price()
    {
        $this->price = Service::find($this->service_id)?->price ?? 0;
    }

    // إضافة
    public function store()
    {
        $this->check();

        DB::beginTransaction();

        try {
            // حفظ في جدول الفواتير
            $single_invoices = new SingleInvoice();
            $single_invoices->invoice_date = date('Y-m-d');
            $single_invoices->patient_id = $this->patient_id;
            $single_invoices->doctor_id = $this->doctor_id;
            $single_invoices->section_id = $this->section_id;
            $single_invoices->service_id = $this->service_id;
            $single_invoices->price = $this->price;
            $single_invoices->discount_value = $this->discount_value;
            $single_invoices->tax_rate = $this->tax_rate;
            // قيمة الضريبة = (السعر - الخصم) * نسبة الضريبة / 100
            $single_invoices->tax_value = ($this->price - $this->discount_value) * $this->tax_rate / 100;
            // الإجمالي = السعر - الخصم + قيمة الضريبة
            $single_invoices->total_with_tax = $this->price - $this->discount_value + $single_invoices->tax_value;
            $single_invoices->type = $this->type;
            $single_invoices->save();

            // في حالة الفاتورة نقدي: حفظ في جدول الصندوق
            if ($this->type == 1) {
                $fund_accounts = new FundAccount();
                $fund_accounts->date = date('Y-m-d');
                $fund_accounts->single_invoice_id = $single_invoices->id;
                $fund_accounts->debit = $single_invoices->total_with_tax;
                $fund_accounts->credit = 0.00;
                $fund_accounts->save();
            } else {
                // في حالة الفاتورة آجل: حفظ في حساب المريض
                $patient_accounts = new PatientAccount();
                $patient_accounts->date = date('Y-m-d');
                $patient_accounts->single_invoice_id = $single_invoices->id;
                $patient_accounts->patient_id = $single_invoices->patient_id;
                $patient_accounts->debit = $single_invoices->total_with_tax;
                $patient_accounts->credit = 0.00;
                $patient_accounts->save();
            }

            DB::commit();
        } catch (\Throwable $e) {
            // لو أي خطوة فشلت، الغي كل اللي اتحفظ
            DB::rollBack();
            throw $e;
        }

        $this->done('success', __('invoices.saved'));
    }

    // املا الفورم ببيانات الفاتورة
    public function edit($id)
    {
        $invoice = SingleInvoice::findOrFail($id);

        $this->fill($invoice->only('patient_id', 'doctor_id', 'service_id', 'type', 'price', 'discount_value', 'tax_rate'));
        $this->get_section();
        $this->invoice_id = $id;
        $this->showTable = false;
        $this->updateMode = true; // lock invoice type
    }

    // تعديل
    public function update()
    {
        $this->check();

        DB::beginTransaction();

        try {
            // تعديل جدول الفواتير
            $single_invoices = SingleInvoice::findOrFail($this->invoice_id);
            $single_invoices->patient_id = $this->patient_id;
            $single_invoices->doctor_id = $this->doctor_id;
            $single_invoices->section_id = $this->section_id;
            $single_invoices->service_id = $this->service_id;
            $single_invoices->price = $this->price;
            $single_invoices->discount_value = $this->discount_value;
            $single_invoices->tax_rate = $this->tax_rate;
            $single_invoices->tax_value = ($this->price - $this->discount_value) * $this->tax_rate / 100;
            $single_invoices->total_with_tax = $this->price - $this->discount_value + $single_invoices->tax_value;
            $single_invoices->type = $this->type;
            $single_invoices->save();

            if ($this->type == 1) {
                // نقدي: تعديل الصندوق
                $fund_accounts = FundAccount::where('single_invoice_id', $single_invoices->id)->first() ?? new FundAccount();
                $fund_accounts->date = $single_invoices->invoice_date;
                $fund_accounts->single_invoice_id = $single_invoices->id;
                $fund_accounts->debit = $single_invoices->total_with_tax;
                $fund_accounts->credit = 0.00;
                $fund_accounts->save();

                // لو كانت آجل قبل كده، تتشال من حساب المريض
                PatientAccount::where('single_invoice_id', $single_invoices->id)->delete();
            } else {
                // آجل: تعديل حساب المريض
                $patient_accounts = PatientAccount::where('single_invoice_id', $single_invoices->id)->first() ?? new PatientAccount();
                $patient_accounts->date = $single_invoices->invoice_date;
                $patient_accounts->single_invoice_id = $single_invoices->id;
                $patient_accounts->patient_id = $single_invoices->patient_id;
                $patient_accounts->debit = $single_invoices->total_with_tax;
                $patient_accounts->credit = 0.00;
                $patient_accounts->save();

                // لو كانت نقدي قبل كده، تتشال من الصندوق
                FundAccount::where('single_invoice_id', $single_invoices->id)->delete();
            }

            DB::commit();
        } catch (\Throwable $e) {
            // لو أي خطوة فشلت، الغي كل اللي اتحفظ
            DB::rollBack();
            throw $e;
        }

        $this->done('info', __('invoices.updated'));
    }

    // حذف
    public function delete()
    {
        SingleInvoice::findOrFail($this->delete_id)->delete();

        $this->done('danger', __('invoices.deleted'));
    }

    public function print($id)
    {
        $this->print_id = $id;
    }

    // التحقق من البيانات
    private function check()
    {
        $request = new StoreSingleInvoiceRequest();
        $this->validate($request->rules(), $request->messages(), $request->attributes());
    }

    // رسالة وإعادة تحميل الصفحة
    private function done($type, $message)
    {
        session()->flash('alert', ['type' => $type, 'message' => $message]);

        $this->redirect(url($this->locale . '/admin/single-invoices'));
    }


    public function render()
    {
        $subTotal = (float) $this->price - (float) $this->discount_value;

        return view('livewire.single_invoices.single-invoices', [
            'single_invoices' => SingleInvoice::with('service', 'patient', 'doctor', 'section')->get(),
            'patients' => Patient::all(),
            'doctors' => Doctor::all(),
            'services' => Service::all(),
            'sub_total' => $subTotal,
            'tax_value' => $subTotal * (float) $this->tax_rate / 100,
        ]);
    }
}
