<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SysSetting extends Model
{
    protected $table = 'sys_settings';

    protected $fillable = [
        'setting_key', 'label', 'setting_group', 'fiscal_year', 'value_type',
        'setting_value', 'description', 'updated_by',
    ];
}
