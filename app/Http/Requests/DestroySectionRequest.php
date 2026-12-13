<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class DestroySectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => ['required', 'exists:sections,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'id.required' => trans('sections.id_required'),
            'id.exists'   => trans('sections.id_exists'),
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        flash($validator->errors()->first())->error()->important();

        throw new HttpResponseException(redirect()->back());
    }
}
