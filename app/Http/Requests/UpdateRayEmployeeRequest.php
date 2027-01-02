<?php

namespace App\Http\Requests;

use App\Models\RayEmployee;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRayEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rayEmployee = RayEmployee::find($this->route('ray_employee'));

        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($rayEmployee?->user_id)],
            'password' => ['nullable', 'string', 'min:8'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => __('invoices.validation.ray_emp_name_required'),
            'name.max'       => __('invoices.validation.ray_emp_name_max'),
            'email.required' => __('invoices.validation.ray_emp_email_required'),
            'email.email'    => __('invoices.validation.ray_emp_email_email'),
            'email.unique'   => __('invoices.validation.ray_emp_email_unique'),
            'password.min'   => __('invoices.validation.ray_emp_password_min'),
        ];
    }
}
