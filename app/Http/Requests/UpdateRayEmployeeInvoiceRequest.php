<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRayEmployeeInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'description_employee' => ['required', 'string'],
            'photos'               => ['nullable', 'array'],
            'photos.*'             => ['image', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'description_employee.required' => __('invoices.validation.ray_report_required'),
            'description_employee.string'   => __('invoices.validation.ray_report_string'),
            'photos.*.image'                => __('invoices.validation.ray_photo_image'),
            'photos.*.max'                  => __('invoices.validation.ray_photo_max'),
        ];
    }
}
