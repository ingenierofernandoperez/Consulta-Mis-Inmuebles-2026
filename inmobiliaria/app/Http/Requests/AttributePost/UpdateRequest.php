<?php

namespace App\Http\Requests\AttributePost;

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
        $attributepost = $this->route('attributepost');
        return $this->user()->can('update', $attributepost);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|unique:attribute_posts,name,' . $this->route('attributepost')->id . '|max:255',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El rol es requerido',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres'
        ];
    }
}
