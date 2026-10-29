<?php

namespace App\Http\Requests\TypeComplex;
use App\Models\TypeComplex;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user()->can('create', TypeComplex::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|unique:type_areas|max:255',
            'slug' => 'nullable|string|max:255',
            'active' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'el tipo de área es requerido',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres',
            'slug.nullable' => 'el prefijo es opcional',
            'slug.string' => 'El formato no es correcto',
            'slug.max' => 'Solo se permite máximo 255 caracteres',
            'active.required' => 'el estado es requerido',
        ];
    }
}
