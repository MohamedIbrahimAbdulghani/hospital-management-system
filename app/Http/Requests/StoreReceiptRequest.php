<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReceiptRequest extends FormRequest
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
            'debit'       => ['required', 'numeric', 'min:0.01', 'max:999999'],
            'description' => ['required', 'string', 'max:500'],
        ];
    }

    // Translated error messages
    public function messages(): array
    {
        return [
            'patient_id.required' => trans('receipts.validation.patient_required'),
            'patient_id.exists'   => trans('receipts.validation.patient_exists'),
            'debit.required'      => trans('receipts.validation.debit_required'),
            'debit.numeric'       => trans('receipts.validation.debit_numeric'),
            'debit.min'           => trans('receipts.validation.debit_min'),
            'debit.max'           => trans('receipts.validation.debit_max'),
            'description.required' => trans('receipts.validation.description_required'),
            'description.string'  => trans('receipts.validation.description_string'),
            'description.max'     => trans('receipts.validation.description_max'),
        ];
    }
}
