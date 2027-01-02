<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRayEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'     => __('invoices.validation.ray_emp_name_required'),
            'name.max'          => __('invoices.validation.ray_emp_name_max'),
            'email.required'    => __('invoices.validation.ray_emp_email_required'),
            'email.email'       => __('invoices.validation.ray_emp_email_email'),
            'email.unique'      => __('invoices.validation.ray_emp_email_unique'),
            'password.required' => __('invoices.validation.ray_emp_password_required'),
            'password.min'      => __('invoices.validation.ray_emp_password_min'),
        ];
    }
}
