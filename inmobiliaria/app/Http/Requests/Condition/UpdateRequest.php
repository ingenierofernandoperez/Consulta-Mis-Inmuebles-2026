<?php

namespace App\Http\Requests\Condition;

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
        $condition = $this->route('condition');
        return $this->user()->can('update', $condition);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|unique:conditions,name,' . $this->route('condition')->id . '|max:255',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'La condición requerida',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres'
        ];
    }
}
