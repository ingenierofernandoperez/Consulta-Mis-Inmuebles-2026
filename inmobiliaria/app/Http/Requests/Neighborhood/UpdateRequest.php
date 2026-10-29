<?php

namespace App\Http\Requests\Neighborhood;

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
        $neighborhood = $this->route('neighborhood');
        return $this->user()->can('update', $neighborhood);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'neighborhood_name' => 'required|max:100',
            'neighborhood_code' => 'required|max:100',
            'city_code' => 'required|max:6', 'exists:cities,city_code',
            'state_code' => 'required|max:3', 'exists:states,state_code',
            'country_code' => 'required|max:3', 'exists:countries,country_code',
        ];
    }

    public function messages()
    {
        return [
            'neighborhood_name.required' => 'La ciudad es requerida',
            'neighborhood_name.max' => 'Solo se permiten 100 caracteres',
            'neighborhood_code.required' => 'El código del barrio es requerido',
            'neighborhood_code.max' => 'Solo se permiten 60 caracteres',
            'city_code.required' => 'El código de la ciudad es requerido',
            'city_code.max' => 'Solo se permiten 6 caracteres',
            'state_code.required' => 'El código del departamento es requerido',
            'state_code.max' => 'Solo se permiten 3 caracteres',
            'country_code.required' => 'El código del país es requerido',
            'country_code.max' => 'Solo se permiten 3 caracteres',
        ];
    }
}
