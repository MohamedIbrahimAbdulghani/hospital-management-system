<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdatePasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'       => ['required', 'exists:doctors,id'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'        => trans('doctors.validation.doctor_not_found'),
            'id.exists'          => trans('doctors.validation.doctor_not_found'),
            'password.required'  => trans('doctors.validation.password_required'),
            'password.min'       => trans('doctors.validation.password_min'),
            'password.confirmed' => trans('doctors.validation.password_confirmed'),
        ];
    }

    // بدل ما يرجع بغلط تحت الخانة، نعرضه في التوستر
    protected function failedValidation(Validator $validator)
    {
        flash($validator->errors()->first())->error()->important();

        throw new HttpResponseException(redirect()->back());
    }
}
