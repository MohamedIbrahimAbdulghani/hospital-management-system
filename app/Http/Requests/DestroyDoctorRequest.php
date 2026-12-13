<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class DestroyDoctorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'page_id'          => ['required', 'in:1,2'],
            // مسح دكتور واحد
            'id'               => ['required_if:page_id,1', 'nullable', 'exists:doctors,id'],
            // مسح مجموعة: أرقام مفصولة بفاصلة
            'delete_select_id' => ['required_if:page_id,2', 'nullable', 'regex:/^\d+(,\d+)*$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'page_id.required'                => trans('doctors.validation.invalid_request'),
            'page_id.in'                      => trans('doctors.validation.invalid_request'),
            'id.required_if'                  => trans('doctors.validation.doctor_not_found'),
            'id.exists'                       => trans('doctors.validation.doctor_not_found'),
            'delete_select_id.required_if'    => trans('doctors.validation.select_at_least_one'),
            'delete_select_id.regex'          => trans('doctors.validation.invalid_request'),
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        flash($validator->errors()->first())->error()->important();

        throw new HttpResponseException(redirect()->back());
    }
}
