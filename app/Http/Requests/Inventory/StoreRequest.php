<?php

namespace App\Http\Requests\Inventory;
use App\Models\Inventory;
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
        return $this->user()->can('create', Inventory::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'type_inventory_id' => 'nullable|exists:type_inventories,id',
            'code' => 'nullable|string|max:20',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'image' => 'nullable|file|cmi_image|max:20480',
            'file' => 'nullable|mimes:pdf',
            'description' => 'nullable',
            'active' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'type_inventory_id.nullable' => 'Este campo es requerido',
            'type_inventory_id.exists' => 'El tipo de inventario no existe en nuestros registros',
            'code.nullable' => 'El campo de código es opcional',
            'code.string' => 'El valor no es correcto',
            'code.max' => 'Solo se permiten 20 caracteres',
            'name.required' => 'El campo de nombre es requerido',
            'name.string' => 'El valor no es correcto',
            'name.max' => 'Solo se permiten 255 caracteres',
            'slug.nullable' => 'El campo de prefijo es requerido',
            'slug.string' => 'El valor no es correcto',
            'slug.max' => 'Solo se permiten 255 caracteres',
            'description.nullable' => 'La descripción es opcional',
            'image.nullable' => 'La imagen es requerida',
            'image.mimes' => 'Solo estas extensiones jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp,avif son permitidas',
            'file.nullable' => 'El brochure es opcional',
            'file.mimes' => 'Solo esta extensión pdf es permitida',
            'active.nullable' => 'El activo es requerido',
        ];
    }
}
