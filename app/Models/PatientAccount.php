<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientAccount extends Model
{
    protected $guarded = [];

    public function single_invoice()
    {
        return $this->belongsTo(SingleInvoice::class,'single_invoice_id');
    }

    public function group_invoice()
    {
        return $this->belongsTo(GroupInvoice::class, 'group_invoice_id');
    }

    public function receipt_account()
    {
        return $this->belongsTo(ReceiptAccount::class,'receipt_id');
    }

    public function payment_account()
    {
        return $this->belongsTo(PaymentAccount::class,'payment_id');
    }
}
