<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLaboratoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'invoice_id'  => ['required', 'exists:invoices,id'],
            'patient_id'  => ['required', 'exists:patients,id'],
            'doctor_id'   => ['required', 'exists:doctors,id'],
            'description' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'invoice_id.required'  => __('invoices.validation.invoice_required'),
            'invoice_id.exists'    => __('invoices.validation.invoice_exists'),
            'patient_id.required'  => __('invoices.validation.patient_required'),
            'patient_id.exists'    => __('invoices.validation.patient_exists'),
            'doctor_id.required'   => __('invoices.validation.doctor_required'),
            'doctor_id.exists'     => __('invoices.validation.doctor_exists'),
            'description.required' => __('invoices.validation.lab_description_required'),
            'description.string'   => __('invoices.validation.lab_description_string'),
        ];
    }
}
