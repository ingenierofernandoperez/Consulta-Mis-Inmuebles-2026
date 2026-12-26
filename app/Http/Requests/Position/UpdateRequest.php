<?php

namespace App\Http\Requests\Position;

use App\Models\Position;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    public function authorize()
    {
        $position = $this->route('position');
        return $this->user() && $position && $this->user()->can('update', $position);
    }

    public function rules()
    {
        Position::ensureSchemaReady();
        $position = $this->route('position');
        $positionId = is_object($position) ? $position->id : (int) $position;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('positions', 'name')->ignore($positionId)->whereNull('deleted_at'),
            ],
            'area' => 'nullable|string|max:120',
            'hierarchy_order' => 'nullable|integer|min:0|max:9999',
            'description' => 'nullable|string',
            'active' => 'nullable|in:Si,No',
            'users' => 'nullable|array',
            'users.*' => 'integer|exists:users,id',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El nombre del cargo es obligatorio.',
            'name.unique' => 'Ya existe otro cargo activo con ese nombre.',
            'name.max' => 'Solo se permiten hasta 255 caracteres.',
        ];
    }
}
