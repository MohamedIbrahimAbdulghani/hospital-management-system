<?php

declare(strict_types=1);

namespace App\Http\Requests;

// Same rules as store, plus the payment id
class UpdatePaymentRequest extends StorePaymentRequest
{
    public function rules(): array
    {
        return parent::rules() + [
            'id' => ['required', 'exists:payment_accounts,id'],
        ];
    }

    public function messages(): array
    {
        return parent::messages() + [
            'id.required' => trans('payments.validation.payment_exists'),
            'id.exists'   => trans('payments.validation.payment_exists'),
        ];
    }
}