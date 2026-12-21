<?php

namespace App\Http\Requests\TypeGlossary;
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
        $typeglossary = $this->route('typeglossary');
        return $this->user()->can('update', $typeglossary);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $id = optional($this->route('typeglossary'))->id;
        return [
            'name' => 'required|unique:type_glossaries,name,' . $id . '|max:255',
            'slug' => 'nullable|max:255',
            'active' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'el tipo de glosario es requerido',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres',
            'slug.required' => 'el prefijo es requerido',
            'slug.max' => 'Solo se permite máximo 255 caracteres',
            'active.required' => 'el activo es requerido',
        ];
    }
}
