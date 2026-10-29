<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class PaymentGateway extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'payment_gateways';

    protected $fillable = [
        'name',
        'type',
        'public_key',
        'private_key',
        'extra_key',
        'test_mode',
        'active',
        'description',
    ];

    protected $dates = ['deleted_at'];

    public function store($request)
    {
        alert()->success('Éxito','La pasarela de pago se ha creado.');
        return self::create($request->all());
    }

    public function my_update($request)
    {
        self::update($request->all());
        alert()->success('Éxito','La pasarela de pago se ha actualizado.');
    }
}
