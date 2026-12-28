<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGroupInvoiceRequest extends FormRequest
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
            'group_id' => 'required|exists:groups,id',
            'type' => 'required|in:1,2',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => __('invoices.validation.required'),
            'exists' => __('invoices.validation.exists'),
            'in' => __('invoices.validation.in'),
        ];
    }

    public function attributes(): array
    {
        return [
            'patient_id' => __('invoices.patient_name'),
            'doctor_id' => __('invoices.doctor_name'),
            'section_id' => __('invoices.section'),
            'group_id' => __('invoices.group_name'),
            'type' => __('invoices.invoice_type'),
        ];
    }
}
