<?php
namespace App\Http\Requests\Service;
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
        $service = $this->route('service');
        return $this->user()->can('update', $service);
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
            'type_service_id ' => 'nullable', 'exists:type_services,id',
            'type_period_id ' => 'nullable', 'exists:type_periods,id',
            'code' => 'nullable',
            'sale_price' => 'nullable',
            'stock' => 'nullable',
            'image' => 'nullable|mimes:jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp',
            'file' => 'nullable|mimes:pdf',
            'barcode' => 'nullable',
            'qrcode' => 'nullable',
            'description' => 'nullable',
            'accepted' => 'nullable|accepted',
            'active' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El campo de nombre es requerido',
            'name.string' => 'El valor no es correcto',
            'name.max' => 'Solo se permiten 255 caracteres',
            'slug.nullable' => 'la abreviación es opcional',
            'code.nullable' => 'El código es opcional',
            'type_service_id.nullable' => 'Este campo es opcional',
            'type_service_id.exists' => 'El tipo de servicio no existe en nuestros registros',
            'description.nullable' => 'La descripción es opcional',
            'image.nullable' => 'La imagen es opcional',
            'image.image' => 'El archivo cargado no es una imagen',
            'image.mimes' => 'Solo estas extensiones jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp son permitidas',
            'file.nullable' => 'El brochure es opcional',
            'file.mimes' => 'Solo esta extensión pdf es permitida',
            'accepted.nullable' => 'Favor lea las políticas y si le parece acepte para poder solicitar servicio',
            'active.required' => 'El activo es requerido',
        ];
    }
}
