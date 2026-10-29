<?php

namespace App\Http\Requests\Permission;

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
        $permission = $this->route('permission');
        return $this->user()->can('update', $permission);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|:255',
            'description' => 'nullable',
            'role_id' => 'required|numeric', 'exists:roles,id',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El permiso es requerido',
            'description.nullable' => 'La descripción es opcional',
            'role_id.required' => 'El campo de rol es requerido',
            'role_id.numeric' => 'El formato no es correcto',
        ];
    }
}
