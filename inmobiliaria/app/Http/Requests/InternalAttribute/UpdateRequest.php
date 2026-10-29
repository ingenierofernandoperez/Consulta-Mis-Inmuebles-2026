<?php

namespace App\Http\Requests\InternalAttribute;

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
        $internalattribute = $this->route('internalattribute');
        return $this->user()->can('update', $internalattribute);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|unique:internal_attributes,name,' . $this->route('internalattribute')->id . '|max:255',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El atributo interno es requerido',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres'
        ];
    }
}
