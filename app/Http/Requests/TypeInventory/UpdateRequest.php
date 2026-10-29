<?php
namespace App\Http\Requests\TypeInventory;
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
        $typeinventory = $this->route('typeinventory');
        return $this->user()->can('update', $typeinventory);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|unique:type_inventories,name,' . $this->route('typeinventory')->id . '|max:255',
            'slug' => 'nullable',
            'description' => 'nullable',
            'active' => 'required',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'el tipo de inventario es requerido',
            'name.string' => 'El valor no es correcto',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres',
            'slug.nullable' => 'la abreviación es opcional',
            'description.nullable' => 'la descripción es opcional',
            'active.required' => 'El estado activo es requerido',
            'icon.nullable' => 'la imagen es opcional',
            'icon.image' => 'El archivo cargado no es una imagen',
            'icon.mimes' => 'Solo están permitidas estas extensiones jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp son permitidas',
            'icon.max' => 'Se permite máximo 2MB de peso',
        ];
    }
}
