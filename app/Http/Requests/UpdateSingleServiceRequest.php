<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSingleServiceRequest extends FormRequest
{
    protected $stopOnFirstFailure = true;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'          => ['required', 'exists:services,id'],
            'name'        => [
                'required', 'string', 'max:255',
                Rule::unique('service_translations', 'name')
                    ->where('locale', app()->getLocale())
                    ->ignore($this->id, 'service_id'),
            ],
            'description' => ['required', 'string'],
            'price'       => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'status'      => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'          => trans('services.validation.id_required'),
            'id.exists'            => trans('services.validation.id_exists'),
            'name.required'        => trans('services.validation.name_required'),
            'name.max'             => trans('services.validation.name_max'),
            'name.unique'          => trans('services.validation.name_unique'),
            'description.required' => trans('services.validation.description_required'),
            'price.required'       => trans('services.validation.price_required'),
            'price.numeric'        => trans('services.validation.price_numeric'),
            'price.min'            => trans('services.validation.price_min'),
            'price.max'            => trans('services.validation.price_max'),
            'status.required'      => trans('services.validation.status_required'),
            'status.boolean'       => trans('services.validation.status_boolean'),
        ];
    }
}