<?php

namespace App\Http\Requests\TypeBanner;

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
        $typebanner = $this->route('typebanner');
        return $this->user()->can('update', $typebanner);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|unique:type_banners,name,' . $this->route('typebanner')->id . '|max:255',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'el tipo de banner es requerido',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres',
        ];
    }
}
