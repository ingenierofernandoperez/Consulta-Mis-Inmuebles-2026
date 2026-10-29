<?php

namespace App\Http\Requests\InternalAttribute;
use App\Models\InternalAttribute;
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
        return $this->user()->can('create', InternalAttribute::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|unique:internal_attributes|max:255',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El atributo interno es requerido',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres'
        ];
    }
}
