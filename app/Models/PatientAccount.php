<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientAccount extends Model
{
    protected $guarded = [];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }

    public function receipt_account(): BelongsTo
    {
        return $this->belongsTo(ReceiptAccount::class, 'receipt_id');
    }

    public function payment_account(): BelongsTo
    {
        return $this->belongsTo(PaymentAccount::class, 'payment_id');
    }
}
