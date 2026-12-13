<?php

namespace App\Http\Requests;

use App\Models\Doctor;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDoctorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // رقم حساب الدكتور اللي بيتعدل (عشان نتجاهله في فحص التكرار)
    private function currentUserId(): ?int
    {
        $param = $this->route('doctor');
        $id = $param instanceof Doctor ? $param->id : $param;

        return Doctor::find($id)?->user_id;
    }

    public function rules(): array
    {
        $userId = $this->currentUserId();

        return [
            'name'           => ['required', 'string', 'max:255'],
            'email'          => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'password'       => ['nullable', 'string', 'min:8'],
            'phone'          => ['nullable', 'string', 'max:20', Rule::unique('users', 'phone')->ignore($userId)],
            'section_id'     => ['required', 'exists:sections,id'],
            'appointments'   => ['required', 'array', 'min:1'],
            'appointments.*' => ['exists:appointments,id'],
            'photo'          => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'           => trans('doctors.validation.name_required'),
            'name.max'                => trans('doctors.validation.name_max'),
            'email.required'          => trans('doctors.validation.email_required'),
            'email.email'             => trans('doctors.validation.email_email'),
            'email.unique'            => trans('doctors.validation.email_unique'),
            'password.min'            => trans('doctors.validation.password_min'),
            'phone.max'               => trans('doctors.validation.phone_max'),
            'phone.unique'            => trans('doctors.validation.phone_unique'),
            'section_id.required'     => trans('doctors.validation.section_required'),
            'section_id.exists'       => trans('doctors.validation.section_exists'),
            'appointments.required'   => trans('doctors.validation.appointments_required'),
            'appointments.min'        => trans('doctors.validation.appointments_required'),
            'appointments.*.exists'   => trans('doctors.validation.appointments_exists'),
            'photo.image'             => trans('doctors.validation.photo_image'),
            'photo.max'               => trans('doctors.validation.photo_max'),
        ];
    }
}
