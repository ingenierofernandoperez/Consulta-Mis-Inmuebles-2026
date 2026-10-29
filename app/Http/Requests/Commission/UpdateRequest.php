<?php

namespace App\Http\Requests\Commission;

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
        $commission = $this->route('commission');
        return $this->user()->can('update', $commission);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|unique:commissions,name,' . $this->route('commission')->id . '|max:255',
            'symbol' => 'required|unique:commissions,symbol,' . $this->route('commission')->id . '|max:3',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'La comisión es requerida',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres',
            'symbol.required' => 'El symbolo es requerido',
            'symbol.unique' => 'El nombre ya está ocupado',
            'symbol.max' => 'Solo se permite máximo 3 caracteres'
        ];
    }
}
