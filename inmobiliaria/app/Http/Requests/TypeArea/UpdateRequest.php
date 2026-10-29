<?php

namespace App\Http\Requests\TypeArea;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $typearea = $this->route('typearea');
        return $this->user()->can('update', $typearea);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|unique:type_areas,name,' . $this->route('typearea')->id . '|max:255',
            'slug' => 'nullable|string|max:255',
            'symbol' => 'required|string|max:10',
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
            'symbol.required' => 'el prefijo es requerido',
            'symbol.string' => 'El formato no es correcto',
            'symbol.max' => 'Solo se permite máximo 10 caracteres',
        ];
    }
}
