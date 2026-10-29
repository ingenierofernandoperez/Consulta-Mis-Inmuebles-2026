<?php

namespace App\Http\Requests\Gender;
use App\Models\Gender;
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
        return $this->user()->can('create', Gender::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string|unique:genders|max:255',
            'symbol' => 'required|string|max:60',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'La moneda es requerida',
            'name.string' => 'El formato no es válido',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres',
            'symbol.required' => 'El simbolo es requerido',
            'symbol.string' => 'El formato no es válido',
            'symbol.max' => 'Solo se permite máximo 60 caracteres'
        ];
    }
}
