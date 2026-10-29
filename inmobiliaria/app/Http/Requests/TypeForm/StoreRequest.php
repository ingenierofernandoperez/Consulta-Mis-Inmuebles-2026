<?php

namespace App\Http\Requests\TypeForm;
use App\Models\TypeForm;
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
        return $this->user()->can('create', TypeForm::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|unique:type_forms|max:255',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'el tipo de formulario es requerido',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres',
        ];
    }
}
