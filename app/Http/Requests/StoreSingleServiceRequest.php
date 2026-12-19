<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSingleServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected $stopOnFirstFailure = true;

    public function rules(): array
    {
        return [
            'name'        => [
                'required', 'string', 'max:255',
                Rule::unique('service_translations', 'name')->where('locale', app()->getLocale()),
            ],
            'price'       => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'description' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'        => trans('services.validation.name_required'),
            'name.max'             => trans('services.validation.name_max'),
            'name.unique'          => trans('services.validation.name_unique'),
            'description.required' => trans('services.validation.description_required'),
            'price.required'       => trans('services.validation.price_required'),
            'price.numeric'        => trans('services.validation.price_numeric'),
            'price.min'            => trans('services.validation.price_min'),
            'price.max'            => trans('services.validation.price_max'),
        ];
    }
}
