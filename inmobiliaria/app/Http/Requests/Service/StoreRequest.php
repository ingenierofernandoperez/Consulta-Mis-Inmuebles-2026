<?php

namespace App\Http\Requests\Service;
use App\Models\Service;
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
        return $this->user()->can('create', Service::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'type_service_id ' => 'required', 'exists:type_services,id',
            'code' => 'required|string|max:20',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
            'image' => 'required|mimes:jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp',
            'file' => 'nullable|mimes:pdf',
            'description' => 'required',
            'accepted' => 'required|accepted',
            'active' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'type_service_id.required' => 'Este campo es requerido',
            'type_service_id.exists' => 'El tipo de servicio no existe en nuestros registros',
            'code.required' => 'El campo de código es opcional',
            'code.string' => 'El valor no es correcto',
            'code.max' => 'Solo se permiten 20 caracteres',
            'name.required' => 'El campo de nombre es requerido',
            'name.string' => 'El valor no es correcto',
            'name.max' => 'Solo se permiten 255 caracteres',
            'slug.required' => 'El campo de prefijo es requerido',
            'slug.string' => 'El valor no es correcto',
            'slug.max' => 'Solo se permiten 255 caracteres',
            'description.required' => 'La descripción es opcional',
            'image.required' => 'La imagen es requerida',
            'image.mimes' => 'Solo estas extensiones jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp son permitidas',
            'file.nullable' => 'El brochure es opcional',
            'file.mimes' => 'Solo esta extensión pdf es permitida',
            'accepted.required' => 'Favor lea las políticas y si le parece acepte para poder solicitar servicio',
            'active.required' => 'El activo es requerido',
        ];
    }
}
