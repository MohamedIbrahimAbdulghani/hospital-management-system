<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UpdateSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => ['required', Rule::exists('sections', 'id')],
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('section_translations', 'name')
                    ->where('locale', app()->getLocale())
                    ->ignore($this->id, 'section_id'),
            ],
            'description' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'          => trans('sections.id_required'),
            'id.exists'            => trans('sections.id_exists'),
            'name.required'        => trans('sections.name_required'),
            'name.unique'          => trans('sections.name_unique'),
            'name.max'             => trans('sections.name_max'),
            'description.required' => trans('sections.description_required'),
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        flash($validator->errors()->first())->error()->important();

        throw new HttpResponseException(redirect()->back());
    }
}
