<?php

namespace App\Http\Requests\Inspection;
use App\Models\Inspection;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user()->can('create',Inspection::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'inspection_name' => 'required|max:100',
            'inspection_code' => 'required|max:60',
            'city_code' => 'required|max:6', 'exists:cities,city_code',
            'state_code' => 'required|max:3', 'exists:states,state_code',
            'country_code' => 'required|max:3', 'exists:countries,country_code',
        ];
    }

    public function messages()
    {
        return [
            'inspection_name.required' => 'La ciudad es requerida',
            'inspection_name.max' => 'Solo se permiten 100 caracteres',
            'inspection_code.required' => 'El código del corregimiento es requerido',
            'inspection_code.max' => 'Solo se permiten 60 caracteres',
            'city_code.required' => 'El código de la ciudad es requerido',
            'city_code.max' => 'Solo se permiten 6 caracteres',
            'state_code.required' => 'El código del departamento es requerido',
            'state_code.max' => 'Solo se permiten 3 caracteres',
            'country_code.required' => 'El código del país es requerido',
            'country_code.max' => 'Solo se permiten 3 caracteres',
        ];
    }
}
