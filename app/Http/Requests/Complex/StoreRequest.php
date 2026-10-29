<?php

namespace App\Http\Requests\Complex;
use App\Models\Complex;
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
        return $this->user()->can('create',Complex::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'complex_name' => 'required|max:255',
            'complex_slug' => 'nullable|max:255',
            'complex_code' => 'nullable|string|unique:complexes,complex_code|max:255',
            'country_code' => 'required|max:3', 'exists:countries,country_code',
            'state_code' => 'required|max:3', 'exists:states,state_code',
            'city_code' => 'required|max:6', 'exists:cities,city_code',
            'neighborhood_code' => 'required|max:60', 'exists:neighborhoods,neighborhood_code',
            'type_complex_id' => 'required', 'exists:type_complexes,id',
            'description' => 'nullable',
            'active' => 'required',          
        ];
    }

    public function messages()
    {
        return [
            'complex_name.required' => 'El nombre de complejo es requerido',
            'country_code.required' => 'El código del país es requerido',
            'country_code.max' => 'Solo se permiten 3 caracteres',
            'state_code.required' => 'El código del departamento es requerido',
            'state_code.max' => 'Solo se permiten 3 caracteres',
            'city_code.required' => 'El código de la ciudad es requerido',
            'city_code.max' => 'Solo se permiten 6 caracteres',
            'neighborhood_code.required' => 'El barrio es requerido',
            'neighborhood_code.max' => 'Solo se permiten 60 caracteres',    
            'type_complex_id.required' => 'El tipo de complejo es requerido',  
            'active.required' => 'El estado es requerido',               
        ];
    }
}
