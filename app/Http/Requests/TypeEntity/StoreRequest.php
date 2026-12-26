<?php

namespace App\Http\Requests\TypeEntity;

use App\Models\TypeEntity;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->can('create', TypeEntity::class);
    }

    public function rules()
    {
        return [
            'name' => 'required|string|unique:type_entities,name|max:255',
            'prefix' => 'nullable|string|max:30',
            'slug' => 'nullable|string|max:30',
            'active' => 'nullable|in:Si,No',
            'show_in_frontend' => 'nullable|in:Si,No',
            'is_real_estate' => 'nullable|in:Si,No',
            'icon' => 'nullable|string|max:60',
            'color' => 'nullable|string|max:30',
            'description' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El nombre del tipo de entidad es obligatorio.',
            'name.unique' => 'Ya existe un tipo de entidad con ese nombre.',
            'name.max' => 'Solo se permite máximo 255 caracteres.',
        ];
    }
}
