<?php

namespace App\Http\Requests\TypeDirection;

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
        $typedirection = $this->route('typedirection');
        return $this->user()->can('update', $typedirection);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|unique:type_directions,name,' . $this->route('typedirection')->id . '|max:255',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'el tipo de dirección es requerido',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres',
        ];
    }
}
