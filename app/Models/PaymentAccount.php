<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentAccount extends Model
{
    protected $guarded = [];

    // Payment voucher belongs to one patient
    public function patients(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }
}
