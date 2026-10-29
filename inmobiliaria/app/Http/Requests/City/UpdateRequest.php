<?php

namespace App\Http\Requests\City;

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
        $city = $this->route('city');
        return $this->user()->can('update', $city);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'city_name' => 'required|max:100',
            'city_code' => 'required|max:6',
            'state_code' => 'required|max:3', 'exists:states,state_code',
            'country_code' => 'required|max:3', 'exists:countries,country_code',
            'flag' => 'nullable|mimes:jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp',
        ];
    }

    public function messages()
    {
        return [
            'city_name.required' => 'La ciudad es requerida',
            'city_name.max' => 'Solo se permiten 100 caracteres',
            'city_code.required' => 'El código de la ciudad es requerido',
            'city_code.max' => 'Solo se permiten 6 caracteres',
            'state_code.required' => 'El departamento es requerido',
            'state_code.max' => 'Solo se permiten 3 caracteres',
            'country_code.required' => 'El país es requerido',
            'country_code.max' => 'Solo se permiten 3 caracteres',
            'flag.nullable' => 'La bandera es opcional',
            'flag.mimes' => 'Solo estas extensiones jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp son permitidas',
        ];
    }
}
