<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AmbulanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // Shared rules for store and update
    public function rules(): array
    {
        return [
            // Ignore the current car on update (id is null on store)
            'car_number' => ['required', 'string', 'max:255', Rule::unique('ambulances', 'car_number')->ignore($this->input('id'))],
            'car_model' => ['required', 'string', 'max:255'],
            'car_year_model' => ['required', 'integer', 'between:1990,' . (date('Y') + 1)],
            'car_type' => ['required', Rule::in(['owned', 'rented'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    // Translated error messages
    public function messages(): array
    {
        return [
            'car_number.required' => trans('ambulances.car_number_required'),
            'car_number.unique' => trans('ambulances.car_number_unique'),
            'car_model.required' => trans('ambulances.car_model_required'),
            'car_year_model.required' => trans('ambulances.year_required'),
            'car_year_model.integer' => trans('ambulances.year_invalid'),
            'car_year_model.between' => trans('ambulances.year_invalid'),
            'car_type.required' => trans('ambulances.type_required'),
            'car_type.in' => trans('ambulances.type_invalid'),
            '*.max' => trans('ambulances.text_max'),
        ];
    }
}
