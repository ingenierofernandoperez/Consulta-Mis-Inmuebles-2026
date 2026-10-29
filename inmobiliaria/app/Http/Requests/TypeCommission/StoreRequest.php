<?php

namespace App\Http\Requests\TypeCommission;
use App\Models\TypeCommission;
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
        return $this->user()->can('create', TypeCommission::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|unique:type_commissions|max:255',
            'symbol' => 'required|unique:type_commissions|max:3',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'el tipo de comisión es requerido',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres',
            'symbol.required' => 'El symbolo es requerido',
            'symbol.unique' => 'El nombre ya está ocupado',
            'symbol.max' => 'Solo se permite máximo 3 caracteres'
        ];
    }
}
