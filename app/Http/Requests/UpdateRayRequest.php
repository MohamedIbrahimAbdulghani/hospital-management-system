<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRayRequest extends FormRequest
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
            'description.required' => __('invoices.validation.ray_description_required'),
            'description.string'   => __('invoices.validation.ray_description_string'),
        ];
    }
}
