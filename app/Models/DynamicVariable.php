<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DynamicVariable extends Model
{
    use SoftDeletes;

    protected $table = 'sys_dynamic_variables';

    protected $fillable = [
        'var_key',
        'label',
        'module_key',
        'group_name',
        'source_table',
        'source_column',
        'value_type',
        'default_value',
        'applicable_modules',
        'description',
        'is_system',
        'active',
        'sort_order',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_system' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function applicableModulesArray(): array
    {
        if (empty($this->applicable_modules)) {
            return ['todos'];
        }
        $decoded = json_decode((string) $this->applicable_modules, true);
        if (is_array($decoded) && !empty($decoded)) {
            return array_values(array_unique($decoded));
        }
        return ['todos'];
    }

    public function appliesToModule(string $moduleKey): bool
    {
        $mods = $this->applicableModulesArray();
        return in_array('todos', $mods, true) || in_array($moduleKey, $mods, true);
    }

    public function token(): string
    {
        return '{{' . $this->var_key . '}}';
    }
}
