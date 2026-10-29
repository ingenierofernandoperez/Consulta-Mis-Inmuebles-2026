<?php

namespace App\Http\Requests\Currency;
use App\Models\Currency;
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
        return $this->user()->can('create', Currency::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|unique:currencies|max:255',
            'slug' => 'nullable|string|max:255',
            'country_code' => 'required|max:3', 'exists:countries,country_code',
            'iso' => 'required|string|max:3',
            'symbol' => 'required|string|max:5'
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'La moneda es requerida',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres',
            'slug.nullable' => 'El prefijo es opcional',
            'slug.string' => 'El formato no es correcto',
            'slug.max' => 'Solo se permiten 255 caracteres',
            'country_code.required' => 'El país es requerido',
            'country_code.max' => 'Solo se permiten 3 caracteres',
            'iso.required' => 'El iso es requerido',
            'iso.string' => 'El formato no es correcto',
            'iso.max' => 'Solo se permite máximo 3 caracteres',
            'symbol.required' => 'El símbolo es requerido',
            'symbol.string' => 'El formato no es correcto',
            'symbol.max' => 'Solo se permite máximo 5 caracteres'
        ];
    }
}
