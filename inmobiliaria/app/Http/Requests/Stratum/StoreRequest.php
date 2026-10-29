<?php

namespace App\Http\Requests\Stratum;
use App\Models\Stratum;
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
        return $this->user()->can('create', Stratum::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string|unique:stratums|max:255',
            'slug' => 'required|string|max:255',
            'number' => 'required|numeric|max:255',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El nombre es requerido',
            'name.string' => 'El formato no es válido',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres',
            'slug.required' => 'El rol es requerido',
            'slug.string' => 'El formato no es válido',
            'slug.max' => 'Solo se permite máximo 255 caracteres',
            'number.required' => 'El número es requerido',
            'number.numeric' => 'El formato no es válido',
            'number.max' => 'Solo se permite máximo 128 digitos'
        ];
    }
}
