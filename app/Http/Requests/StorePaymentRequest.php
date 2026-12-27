<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // Validation rules
    public function rules(): array
    {
        return [
            'patient_id'  => ['required', 'exists:patients,id'],
            'amount'       => ['required', 'numeric', 'min:0.01', 'max:999999'],
            'description' => ['required', 'string', 'max:500'],
        ];
    }

    // Translated error messages
    public function messages(): array
    {
        return [
            'patient_id.required' => trans('payments.validation.patient_required'),
            'patient_id.exists'   => trans('payments.validation.patient_exists'),
            'amount.required'      => trans('payments.validation.amount_required'),
            'amount.numeric'       => trans('payments.validation.amount_numeric'),
            'amount.min'           => trans('payments.validation.amount_min'),
            'amount.max'           => trans('payments.validation.amount_max'),
            'description.required' => trans('payments.validation.description_required'),
            'description.string'  => trans('payments.validation.description_string'),
            'description.max'     => trans('payments.validation.description_max'),
        ];
    }
}
