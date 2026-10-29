<?php

namespace App\Http\Requests\IndustryAttribute;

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
        $industryattribute = $this->route('industryattribute');
        return $this->user()->can('update', $industryattribute);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|unique:industry_attributes,name,' . $this->route('industryattribute')->id . '|max:255',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El atributo del sector es requerido',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres'
        ];
    }
}
