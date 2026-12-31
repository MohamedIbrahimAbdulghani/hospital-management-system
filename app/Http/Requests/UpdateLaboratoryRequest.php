<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLaboratoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'description' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'description.required' => __('invoices.validation.lab_description_required'),
            'description.string'   => __('invoices.validation.lab_description_string'),
        ];
    }
}
