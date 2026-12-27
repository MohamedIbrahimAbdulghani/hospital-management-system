<?php

declare(strict_types=1);

namespace App\Http\Requests;

// Same rules as store, plus the receipt id
class UpdateReceiptRequest extends StoreReceiptRequest
{
    public function rules(): array
    {
        return parent::rules() + [
            'id' => ['required', 'exists:receipt_accounts,id'],
        ];
    }

    public function messages(): array
    {
        return parent::messages() + [
            'id.required' => trans('receipts.validation.receipt_exists'),
            'id.exists'   => trans('receipts.validation.receipt_exists'),
        ];
    }
}
