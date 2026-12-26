<?php

namespace App\Livewire;

use App\Http\Requests\StoreSingleInvoiceRequest;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Service;
use App\Models\SingleInvoice;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class SingleInvoices extends Component
{

    // خانات الفورم
    public $patient_id = '';
    public $doctor_id = '';
    public $section_id;          // رقم القسم (بيتحفظ في الداتابيز)
    public $section_name = '';   // اسم القسم (بيظهر في الخانة بس)
    public $type = '';           // 1 = نقدي ، 2 = آجل
    public $service_id = '';
    public $price = 0;
    public $discount_value = 0;
    public $tax_rate = 17;

    public $showTable = true;    // true = الجدول ، false = الفورم
    public $alertText = '';      // نص الرسالة اللي فوق
    public $alertType = 'success'; // لونها: success أو info أو danger

    public $invoice_id;          // فاضي = إضافة ، فيه رقم = تعديل

    public $delete_id;           // لما يبقى فيه رقم الـ popup بتظهر

    public $delete_name = '';    // الاسم اللي بيظهر في الـ popup

    public $locale;              // لغة الصفحة: ar أو en

    public $pageUrl;             // رابط الصفحة


    // بتشتغل مرة واحدة أول ما الصفحة تحمل
    public function mount()
    {
        $this->locale = app()->getLocale();
        $this->pageUrl = request()->url();

        // لو فيه رسالة متخزنة من قبل إعادة التحميل، اعرضها
        $alert = session('invoice_alert');

        if ($alert) {
            $this->showAlert($alert['type'], $alert['message']);
        }
    }

    // بتشتغل مع كل ضغطة بعد كده، عشان اللغة ماتتغيرش
    public function hydrate()
    {
        app()->setLocale($this->locale);
    }

    // زرار "إضافة فاتورة جديدة"
    public function show_form_add()
    {
        $this->closeAlert();
        $this->showTable = false;
    }

    // لما تختار دكتور: هات القسم بتاعه
    public function get_section()
    {
        $doctor = Doctor::find($this->doctor_id);

        if ($doctor) {
            $this->section_id = $doctor->section_id;
            $this->section_name = $doctor->section?->name;
        } else {
            $this->section_id = null;
            $this->section_name = '';
        }
    }

    // لما تختار خدمة: هات سعرها
    public function get_price()
    {
        $service = Service::find($this->service_id);

        if ($service) {
            $this->price = $service->price;
        } else {
            $this->price = 0;
        }
    }


    // زرار القلم: املا الفورم ببيانات الفاتورة
    public function edit($id)
    {
        $invoice = SingleInvoice::findOrFail($id);

        $this->closeAlert();

        $this->invoice_id = $invoice->id;
        $this->patient_id = $invoice->patient_id;
        $this->doctor_id = $invoice->doctor_id;
        $this->service_id = $invoice->service_id;
        $this->type = $invoice->type;
        $this->price = $invoice->price;
        $this->discount_value = $invoice->discount_value;
        $this->tax_rate = $invoice->tax_rate;

        $this->get_section();

        $this->showTable = false;
    }

    // زرار "تأكيد البيانات"
    public function store()
    {
        // أولاً: اتأكد من البيانات
        $this->validateForm();

        // ثانياً: جهز البيانات
        $data = [
            'patient_id' => $this->patient_id,
            'doctor_id' => $this->doctor_id,
            'section_id' => $this->section_id,
            'service_id' => $this->service_id,
            'price' => $this->price,
            'discount_value' => $this->discount_value,
            'tax_rate' => $this->tax_rate,
            'tax_value' => $this->taxValue(),
            'total_with_tax' => $this->total(),
            'type' => $this->type,
        ];

        // ثالثاً: لو فيه invoice_id يبقى تعديل، غير كده إضافة
        if ($this->invoice_id) {
            SingleInvoice::findOrFail($this->invoice_id)->update($data);

            $this->reloadPage('info', __('invoices.updated'));
        } else {
            $data['invoice_date'] = now()->toDateString();
            SingleInvoice::create($data);

            $this->reloadPage('success', __('invoices.saved'));
        }
    }

    // القواعد والرسائل موجودة في StoreSingleInvoiceRequest
    private function validateForm()
    {
        $this->closeAlert();
        $this->resetErrorBag();

        $request = new StoreSingleInvoiceRequest();

        try {
            $this->validate($request->rules(), $request->messages(), $request->attributes());
        } catch (ValidationException $e) {
            // أظهر الرسالة الحمرا، وبعدين وقف الحفظ
            $this->showAlert('danger', $e->validator->errors()->first());
            throw $e;
        }
    }

    // السعر بعد الخصم
    private function subTotal()
    {
        return (float) $this->price - (float) $this->discount_value;
    }

    // قيمة الضريبة
    private function taxValue()
    {
        return $this->subTotal() * (float) $this->tax_rate / 100;
    }

    // الإجمالي مع الضريبة
    private function total()
    {
        return $this->subTotal() + $this->taxValue();
    }


    // زرار السلة: افتح الـ popup
    public function confirmDelete($id)
    {
        $this->closeAlert();

        $invoice = SingleInvoice::findOrFail($id);

        $this->delete_id = $invoice->id;
        $this->delete_name = $invoice->service?->name . ' - ' . $invoice->patient?->name;
    }

    // زرار "إلغاء"
    public function cancelDelete()
    {
        $this->delete_id = null;
    }

    // زرار "حذف" اللي جوه الـ popup
    public function delete()
    {
        SingleInvoice::findOrFail($this->delete_id)->delete();

        $this->reloadPage('danger', __('invoices.deleted'));
    }


    private function showAlert($type, $message)
    {
        $this->alertType = $type;
        $this->alertText = $message;
    }

    // زرار X
    public function closeAlert()
    {
        $this->alertText = '';
    }

    // بنعيد تحميل الصفحة عشان شكل الجدول (البحث والصفحات) مايضيعش
    private function reloadPage($type = '', $message = '')
    {
        if ($message) {
            // flash = خزنها لمرة واحدة بس
            session()->flash('invoice_alert', ['type' => $type, 'message' => $message]);
        }

        $this->redirect($this->pageUrl);
    }

    public function render()
    {
        return view('livewire.single_invoices.single-invoices', [
            'single_invoices' => SingleInvoice::with('service', 'patient', 'doctor', 'section')->get(),
            'patients' => Patient::all(),
            'doctors' => Doctor::all(),
            'services' => Service::all(),
            'sub_total' => $this->subTotal(),
            'tax_value' => $this->taxValue(),
        ]);
    }
}