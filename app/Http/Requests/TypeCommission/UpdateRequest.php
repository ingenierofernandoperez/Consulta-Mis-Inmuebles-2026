<?php

namespace App\Http\Requests\TypeCommission;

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
        $typecommission = $this->route('typecommission');
        return $this->user()->can('update', $typecommission);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|unique:type_commissions,name,' . $this->route('typecommission')->id . '|max:255',
            'symbol' => 'required|unique:type_commissions,symbol,' . $this->route('typecommission')->id . '|max:3',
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
