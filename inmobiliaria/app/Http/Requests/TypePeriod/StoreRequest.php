<?php

namespace App\Http\Requests\TypePeriod;
use App\Models\TypePeriod;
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
        return $this->user()->can('create', TypePeriod::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string|unique:type_periods|max:255',
            'slug' => 'nullable|string|max:255',
            'number' => 'required|numeric',
            'active' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'el tipo de período es requerido',
            'name.string' => 'El valor no es correcto',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres',
            'slug.nullable' => 'el slug amigable es opcional',
            'slug.string' => 'El valor no es correcto',
            'slug.max' => 'Solo se permite máximo 255 caracteres',
            'number.required' => 'El número es requerido',
            'number.numeric' => 'El valor no es correcto',
            'active.required' => 'El activo si o no es requerido',
        ];
    }
}
