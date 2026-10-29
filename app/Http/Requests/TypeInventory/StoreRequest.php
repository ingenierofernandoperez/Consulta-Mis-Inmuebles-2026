<?php

namespace App\Http\Requests\TypeInventory;
use App\Models\TypeInventory;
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
        return $this->user()->can('create', TypeInventory::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string|unique:type_inventories|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable',
            'icon' => 'required|image|mimes:jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp|max:2048',
            'active' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'el tipo de inventario es requerido',
            'name.string' => 'El valor no es correcto',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres',
            'slug.nullable' => 'el slug amigable es opcional',
            'slug.string' => 'El valor no es correcto',
            'slug.max' => 'Solo se permite máximo 255 caracteres',
            'description.nullable' => 'la descripción es opcional',
            'icon.required' => 'la imagen es requerida',
            'icon.image' => 'El archivo cargado no es una imagen',
            'icon.mimes' => 'Solo están permitidas estas extensiones jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp son permitidas',
            'icon.max' => 'Se permite máximo 2MB de peso',
        ];
    }
}
