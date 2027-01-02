<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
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
            'diagnosis'   => ['required', 'string'],
            'medicine'    => ['nullable', 'string'],
            'review_date' => ['required', 'date'],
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
            'diagnosis.required'   => __('invoices.validation.diagnosis_required'),
            'diagnosis.string'     => __('invoices.validation.diagnosis_string'),
            'medicine.required'    => __('invoices.validation.medicine_required'),
            'medicine.string'      => __('invoices.validation.medicine_string'),
            'review_date.required' => __('invoices.validation.review_date_required'),
            'review_date.date'     => __('invoices.validation.review_date_date'),
        ];
    }
}
