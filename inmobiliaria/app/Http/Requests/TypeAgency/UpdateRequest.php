<?php

namespace App\Http\Requests\TypeAgency;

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
        $typeagency = $this->route('typeagency');
        return $this->user()->can('update', $typeagency);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'type_agency_name' => 'required|unique:type_agencies,type_agency_name,' . $this->route('typeagency')->id . '|max:255',
        ];
    }

    public function messages()
    {
        return [
            'type_agency_name.required' => 'el tipo de agencia es requerido',
            'type_agency_name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres',
            'active.required' => 'el tipo de agencia es requerido',
        ];
    }
}
