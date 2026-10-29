<?php
namespace App\Http\Requests\Inventory;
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
        $inventory = $this->route('inventory');
        return $this->user()->can('update', $inventory);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'nullable',
            'code' => 'nullable',
            'type_inventory_id ' => 'nullable', 'exists:type_inventories,id',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp',
            'file' => 'nullable|mimes:pdf',
            'active' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El inventario es requerido',
            'name.string' => 'El valor no es correcto',
            'name.max' => 'Solo se permiten 255 caracteres',
            'slug.nullable' => 'la abreviación es opcional',
            'code.nullable' => 'El código es opcional',
            'type_inventory_id.nullable' => 'Este campo es opcional',
            'type_inventory_id.exists' => 'El tipo de inventario no existe en nuestros registros',
            'description.nullable' => 'La descripción es opcional',
            'image.nullable' => 'La imagen es opcional',
            'image.image' => 'El archivo cargado no es una imagen',
            'image.mimes' => 'Solo estas extensiones jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp son permitidas',
            'file.nullable' => 'El brochure es opcional',
            'file.mimes' => 'Solo esta extensión pdf es permitida',
            'active.required' => 'El activo es requerido',
        ];
    }
}
