<?php

namespace App\Http\Requests\State;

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
        $state = $this->route('state');
        return $this->user()->can('update', $state);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'state_name' => 'required|max:100',
            'state_code' => 'required|max:3',
            'country_code' => 'required|max:3', 'exists:countries,country_code',
            'flag' => 'nullable|mimes:jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp',
        ];
    }

    public function messages()
    {
        return [
            'state_name.required' => 'El departamento es requerido',
            'state_name.max' => 'Solo se permiten 100 caracteres',
            'state_code.required' => 'El código de departamento es requerido',
            'state_code.max' => 'Solo se permiten 3 caracteres',
            'country_code.required' => 'El país es requerido',
            'country_code.max' => 'Solo se permiten 3 caracteres',
            'flag.nullable' => 'La bandera es opcional',
            'flag.mimes' => 'Solo estas extensiones jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp son permitidas',
        ];
    }
}
