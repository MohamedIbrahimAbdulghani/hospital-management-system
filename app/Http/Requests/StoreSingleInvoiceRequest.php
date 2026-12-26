<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSingleInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'section_id' => 'required|exists:sections,id',
            'service_id' => 'required|exists:services,id',
            'type' => 'required|in:1,2',
            'price' => 'required|numeric|min:0',
            'discount_value' => 'required|numeric|min:0|lte:price',
            'tax_rate' => 'required|numeric|between:0,100',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => __('invoices.validation.required'),
            'exists' => __('invoices.validation.exists'),
            'in' => __('invoices.validation.in'),
            'numeric' => __('invoices.validation.numeric'),
            'min' => __('invoices.validation.min'),
            'between' => __('invoices.validation.between'),
            'discount_value.lte' => __('invoices.validation.discount_lte'),
        ];
    }

    public function attributes(): array
    {
        return [
            'patient_id' => __('invoices.patient_name'),
            'doctor_id' => __('invoices.doctor_name'),
            'section_id' => __('invoices.section'),
            'service_id' => __('invoices.service_name'),
            'type' => __('invoices.invoice_type'),
            'price' => __('invoices.service_price'),
            'discount_value' => __('invoices.discount_value'),
            'tax_rate' => __('invoices.tax_rate'),
        ];
    }
}
