<?php

namespace App\Http\Requests\TypeGlossary;
use App\Models\TypeGlossary;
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
        return $this->user()->can('create', TypeGlossary::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|unique:type_glossaries|max:255',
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
