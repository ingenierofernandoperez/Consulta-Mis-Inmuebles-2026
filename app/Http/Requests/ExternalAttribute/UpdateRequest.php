<?php

namespace App\Http\Requests\ExternalAttribute;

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
        $externalattribute = $this->route('externalattribute');
        return $this->user()->can('update', $externalattribute);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|unique:external_attributes,name,' . $this->route('externalattribute')->id . '|max:255',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El atributo externo es requerido',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres'
        ];
    }
}
