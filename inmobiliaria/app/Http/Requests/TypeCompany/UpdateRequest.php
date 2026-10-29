<?php

namespace App\Http\Requests\TypeCompany;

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
        $typecompany = $this->route('typecompany');
        return $this->user()->can('update', $typecompany);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|unique:type_companies,name,' . $this->route('typecompany')->id . '|max:255',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'el tipo de compañía es requerido',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres',
        ];
    }
}
