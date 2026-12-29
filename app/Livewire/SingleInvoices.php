<?php

namespace App\Livewire;

use App\Http\Requests\StoreSingleInvoiceRequest;
use App\Models\Doctor;
use App\Models\FundAccount;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\PatientAccount;
use App\Models\Service;
use App\Models\SiteSetting;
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
            $single_invoices = new Invoice();
            $single_invoices->invoice_type = 1; // 1 = فاتورة مفردة، 2 = فاتورة مجموعة
            $single_invoices->invoice_date = date('Y-m-d');
            $single_invoices->patient_id = $this->patient_id;
            $single_invoices->doctor_id = $this->doctor_id;
            $single_invoices->section_id = $this->section_id;
            $single_invoices->service_id = $this->service_id;
            $single_invoices->group_id = null;
            $single_invoices->price = $this->price;
            $single_invoices->discount_value = $this->discount_value;
            $single_invoices->tax_rate = $this->tax_rate;
            // قيمة الضريبة = (السعر - الخصم) * نسبة الضريبة / 100
            $single_invoices->tax_value = ($this->price - $this->discount_value) * $this->tax_rate / 100;
            // الإجمالي = السعر - الخصم + قيمة الضريبة
            $single_invoices->total_with_tax = $this->price - $this->discount_value + $single_invoices->tax_value;
            $single_invoices->payment_type = $this->type; // 1 = نقدي، 2 = آجل
            $single_invoices->invoice_status = 1; // 1 = تحت الإجراء، 2 = مراجعة، 3 = مكتملة
            $single_invoices->save();

            // 1 = نقدي: حفظ في جدول الصندوق
            if ($this->type == 1) {
                $fund_accounts = new FundAccount();
                $fund_accounts->date = date('Y-m-d');
                $fund_accounts->invoice_id = $single_invoices->id;
                $fund_accounts->debit = $single_invoices->total_with_tax;
                $fund_accounts->credit = 0.00;
                $fund_accounts->save();
            } else {
                // 2 = آجل: حفظ في حساب المريض
                $patient_accounts = new PatientAccount();
                $patient_accounts->date = date('Y-m-d');
                $patient_accounts->invoice_id = $single_invoices->id;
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
        // 1 = فاتورة مفردة
        $invoice = Invoice::where('invoice_type', 1)->findOrFail($id);

        $this->fill($invoice->only('patient_id', 'doctor_id', 'service_id', 'price', 'discount_value', 'tax_rate'));
        $this->type = $invoice->payment_type;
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
            // تعديل جدول الفواتير (1 = فاتورة مفردة)
            $single_invoices = Invoice::where('invoice_type', 1)->findOrFail($this->invoice_id);
            $single_invoices->patient_id = $this->patient_id;
            $single_invoices->doctor_id = $this->doctor_id;
            $single_invoices->section_id = $this->section_id;
            $single_invoices->service_id = $this->service_id;
            $single_invoices->group_id = null;
            $single_invoices->price = $this->price;
            $single_invoices->discount_value = $this->discount_value;
            $single_invoices->tax_rate = $this->tax_rate;
            $single_invoices->tax_value = ($this->price - $this->discount_value) * $this->tax_rate / 100;
            $single_invoices->total_with_tax = $this->price - $this->discount_value + $single_invoices->tax_value;
            $single_invoices->payment_type = $this->type; // 1 = نقدي، 2 = آجل
            $single_invoices->save();

            if ($this->type == 1) {
                // 1 = نقدي: تعديل الصندوق
                $fund_accounts = FundAccount::where('invoice_id', $single_invoices->id)->first() ?? new FundAccount();
                $fund_accounts->date = $single_invoices->invoice_date;
                $fund_accounts->invoice_id = $single_invoices->id;
                $fund_accounts->debit = $single_invoices->total_with_tax;
                $fund_accounts->credit = 0.00;
                $fund_accounts->save();

                // لو كانت آجل قبل كده، تتشال من حساب المريض
                PatientAccount::where('invoice_id', $single_invoices->id)->delete();
            } else {
                // 2 = آجل: تعديل حساب المريض
                $patient_accounts = PatientAccount::where('invoice_id', $single_invoices->id)->first() ?? new PatientAccount();
                $patient_accounts->date = $single_invoices->invoice_date;
                $patient_accounts->invoice_id = $single_invoices->id;
                $patient_accounts->patient_id = $single_invoices->patient_id;
                $patient_accounts->debit = $single_invoices->total_with_tax;
                $patient_accounts->credit = 0.00;
                $patient_accounts->save();

                // لو كانت نقدي قبل كده، تتشال من الصندوق
                FundAccount::where('invoice_id', $single_invoices->id)->delete();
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
        // 1 = فاتورة مفردة
        Invoice::where('invoice_type', 1)->findOrFail($this->delete_id)->delete();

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

        $settings = (object) [
            'hospital_address' => app()->getLocale() === 'ar'
                ? SiteSetting::get('hospital_address_ar', trans('print.address'))
                : SiteSetting::get('hospital_address_en', trans('print.address')),
            'hotline_phone' => SiteSetting::get('hotline_phone', '16000'),
            'hospital_email' => SiteSetting::get('hospital_email', 'support@hospital.com'),
        ];

        return view('livewire.single_invoices.single-invoices', [
            // 1 = الفواتير المفردة فقط
            'single_invoices' => Invoice::where('invoice_type', 1)
                ->with('service', 'patient', 'doctor', 'section')
                ->get(),
            'patients' => Patient::all(),
            'doctors' => Doctor::all(),
            'services' => Service::all(),
            'sub_total' => $subTotal,
            'tax_value' => $subTotal * (float) $this->tax_rate / 100,
            'settings' => $settings,
        ]);
    }
}
