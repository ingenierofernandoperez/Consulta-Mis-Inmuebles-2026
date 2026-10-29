<?php

namespace App\Http\Requests\Product;
use App\Models\Product;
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
        return $this->user()->can('create', Product::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'type_product_id ' => 'null', 'exists:type_products,id',
            'code' => 'null|string|max:20',
            'name' => 'required|string|max:255',
            'slug' => 'null|string|max:255',
            'image' => 'nullable|mimes:jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp,avif',
            'file' => 'nullable|mimes:pdf',
            'description' => 'required',
            'active' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'type_product_id.nullable' => 'Este campo es requerido',
            'type_product_id.exists' => 'El tipo de producto no existe en nuestros registros',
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
