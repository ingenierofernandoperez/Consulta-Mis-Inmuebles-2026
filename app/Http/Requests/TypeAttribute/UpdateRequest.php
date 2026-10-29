<?php

namespace App\Http\Requests\TypeAttribute;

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
        $typeattribute = $this->route('typeattribute');
        return $this->user()->can('update', $typeattribute);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|unique:type_attributes,name,' . $this->route('typeattribute')->id . '|max:255',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'el tipo de atributo es requerido',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres',
        ];
    }
}
