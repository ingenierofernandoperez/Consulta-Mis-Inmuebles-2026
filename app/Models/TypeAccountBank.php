<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TypeAccountBank extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'type_accounts_banks';

    protected $fillable = [
        'name',
        'active',
    ];
}
