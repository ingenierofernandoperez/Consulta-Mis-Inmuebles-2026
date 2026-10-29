<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'user_id',
        'type_document',
        'document_number',
        'name',
        'email',
        'phone',
        'concept',
        'amount',
        'payment_date',
        'status',
        'observations',
    ];
}
