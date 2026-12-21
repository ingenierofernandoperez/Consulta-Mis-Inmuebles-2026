<?php

namespace App\Http\Requests\Speciality;

use App\Models\Speciality;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() && $this->user()->can('create', Speciality::class);
    }

    public function rules()
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('specialities', 'name')->whereNull('deleted_at'),
            ],
            'description' => 'nullable|string|max:65000',
            'active' => 'nullable|in:Si,No',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El nombre de la especialidad es obligatorio.',
            'name.unique' => 'Ya existe una especialidad activa con este nombre.',
            'name.max' => 'El nombre no puede superar los 255 caracteres.',
            'description.max' => 'La descripción es demasiado extensa.',
        ];
    }
}
