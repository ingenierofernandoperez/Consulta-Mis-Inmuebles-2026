<?php

namespace App\Http\Requests\Position;

use App\Models\Position;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() && $this->user()->can('create', Position::class);
    }

    public function rules()
    {
        Position::ensureSchemaReady();

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('positions', 'name')->whereNull('deleted_at'),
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
            'name.unique' => 'Ya existe un cargo activo con ese nombre.',
            'name.max' => 'Solo se permiten hasta 255 caracteres.',
        ];
    }
}
