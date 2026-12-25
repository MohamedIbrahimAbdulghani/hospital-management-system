<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InsuranceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // Shared rules for store and update
    public function rules(): array
    {
        // Null on store, record id on update
        $id = $this->input('id');

        return [
            'insurance_code' => ['required', 'string', 'max:255', Rule::unique('insurances', 'insurance_code')->ignore($id)],
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('insurance_translations', 'name')
                    ->where('locale', app()->getLocale())
                    ->ignore($id, 'insurance_id'),
            ],
            'discount_percentage' => ['required', 'numeric', 'between:0,100'],
            'company_rate' => ['required', 'numeric', 'between:0,100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    // Translated error messages
    public function messages(): array
    {
        return [
            'insurance_code.required' => trans('insurances.code_required'),
            'insurance_code.unique' => trans('insurances.code_unique'),
            'name.required' => trans('insurances.name_required'),
            'name.unique' => trans('insurances.name_unique'),
            'discount_percentage.required' => trans('insurances.discount_required'),
            'discount_percentage.numeric' => trans('insurances.discount_invalid'),
            'discount_percentage.between' => trans('insurances.discount_invalid'),
            'company_rate.required' => trans('insurances.rate_required'),
            'company_rate.numeric' => trans('insurances.rate_invalid'),
            'company_rate.between' => trans('insurances.rate_invalid'),
            '*.max' => trans('insurances.text_max'),
        ];
    }
}
