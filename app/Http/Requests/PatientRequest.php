<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Patient;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // Shared rules for store and update
    public function rules(): array
    {
        // Null on store, patient id on update
        $id = $this->input('id');
        $userId = $id ? Patient::find($id)?->user_id : null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'phone' => ['required', 'string', 'regex:/^01[0125][0-9]{8}$/', Rule::unique('users', 'phone')->ignore($userId)],
            'national_id' => ['required', 'digits:14', Rule::unique('patients', 'national_id')->ignore($id)],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'blood_type' => ['required', Rule::in(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])],
            'marital_status' => ['required', Rule::in(['single', 'married', 'divorced', 'widowed'])],
            'nationality' => ['nullable', Rule::in(array_keys(trans('patients.nationalities')))],
            'city' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'emergency_contact_name' => ['nullable', 'string', 'max:255'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:20'],
            'emergency_contact_relation' => ['nullable', 'string', 'max:255'],
            'allergies' => ['nullable', 'string', 'max:2000'],
            'chronic_diseases' => ['nullable', 'string', 'max:2000'],
        ];
    }

    // Translated error messages
    public function messages(): array
    {
        return [
            'name.required' => trans('patients.name_required'),
            'email.required' => trans('patients.email_required'),
            'email.email' => trans('patients.email_invalid'),
            'email.unique' => trans('patients.email_unique'),
            'phone.required' => trans('patients.phone_required'),
            'phone.regex' => trans('patients.phone_invalid'),
            'phone.unique' => trans('patients.phone_unique'),
            'national_id.digits' => trans('patients.national_id_invalid'),
            'national_id.unique' => trans('patients.national_id_unique'),
            'date_of_birth.date' => trans('patients.birth_date_invalid'),
            'date_of_birth.before_or_equal' => trans('patients.birth_date_invalid'),
            'national_id.required' => trans('patients.national_id_required'),
            'date_of_birth.required' => trans('patients.date_of_birth_required'),
            'gender.required' => trans('patients.gender_required'),
            'blood_type.required' => trans('patients.blood_type_required'),
            'marital_status.required' => trans('patients.marital_status_required'),
            'city.required' => trans('patients.city_required'),
            'address.required' => trans('patients.address_required'),
            '*.in' => trans('patients.choice_invalid'),
            '*.max' => trans('patients.text_max'),
        ];
    }
}
