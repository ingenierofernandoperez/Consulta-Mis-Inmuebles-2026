<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'cash_receipt_id',
        'payment_gateway_id',
        'reference',
        'gateway_reference',
        'amount',
        'currency',
        'status',
        'payment_method',
        'gateway_response',
    ];

    public function cashReceipt()
    {
        return $this->belongsTo(CashReceipt::class);
    }

    public function paymentGateway()
    {
        return $this->belongsTo(PaymentGateway::class);
    }
}
