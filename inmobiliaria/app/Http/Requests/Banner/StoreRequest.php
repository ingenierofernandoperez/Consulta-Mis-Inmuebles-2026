<?php

namespace App\Http\Requests\Banner;
use App\Models\Banner;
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
        return $this->user()->can('create', Banner::class);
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
            'subtitle' => 'nullable|string|max:255',
            'type_banner_id ' => 'required', 'exists:type_banners,id',
            'country_id' => 'required|string|max:3', 'exists:countries,id',
            'state_id' => 'required|string|max:3', 'exists:states,id',
            'city_id' => 'required|string|max:6', 'exists:cities,id',
            'address' => 'nullable|string|max:500',
            'latitude' => 'nullable|string|max:100',
            'longitude' => 'nullable|string|max:100',
            'map_link' => 'nullable|string|max:255',
            'map_code' => 'nullable|string',
            'movil' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|string',
            'url' => 'nullable|string',
            'link' => 'nullable|string',
            'link_youtube' => 'nullable|string',
            'description' => 'nullable',
            'long_banner' => 'nullable|mimes:jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp',
            'short_banner' => 'nullable|mimes:jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp',
            'pdf' => 'nullable|mimes:pdf',
            'active' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El campo de titulo es requerido',
            'name.string' => 'El valor no es correcto',
            'name.max' => 'Solo se permiten 255 caracteres',
            'subtitle.nullable' => 'El campo de subtitulo es opcional',
            'subtitle.string' => 'El valor no es correcto',
            'subtitle.max' => 'Solo se permiten 255 caracteres',
            'type_banner_id.required' => 'Este campo es requerido',
            'type_banner_id.exists' => 'El tipo de banner no existe en nuestros registros',
            'country_id.required' => 'Este campo es requerido',
            'country_id.string' => 'El valor no es correcto',
            'country_id.max' => 'Solo se permiten 3 caracteres',
            'country_id.exists' => 'El país no existe en nuestros registros',
            'state_id.required' => 'Este campo es requerido',
            'state_id.string' => 'El valor no es correcto',
            'state_id.max' => 'Solo se permiten 3 caracteres',
            'state_id.exists' => 'El departamento no existe en nuestros registros',
            'city_id.required' => 'Este campo es requerido',
            'city_id.string' => 'El valor no es correcto',
            'city_id.max' => 'Solo se permiten 6 caracteres',
            'city_id.exists' => 'La ciudad no existe en nuestros registros',
            'address.nullable' => 'Este campo es opcional',
            'address.string' => 'El valor no es correcto',
            'address.max' => 'Solo se permiten 500 caracteres',
            'latitude.string' => 'El valor no es correcto',
            'latitude.max' => 'Solo se permiten 100 caracteres',
            'longitude.string' => 'El valor no es correcto',
            'longitude.max' => 'Solo se permiten 100 caracteres',
            'map_link.nullable' => 'El campo de link mapa es opcional',
            'map_link.string' => 'El valor no es correcto',
            'map_link.max' => 'Solo se permiten 255 caracteres',
            'map_code.nullable' => 'El campo de codigo mapa es opcional',
            'map_code.string' => 'El valor no es correcto',
            'movil.nullable' => 'Este campo es opcional',
            'movil.string' => 'El valor no es correcto',
            'movil.max' => 'Solo se permiten 20 caracteres',
            'phone.nullable' => 'Este campo es opcional',
            'phone.string' => 'El valor no es correcto',
            'phone.max' => 'Solo se permiten 20 caracteres',
            'url.nullable' => 'El campo sitio web es opcional',
            'url.string' => 'El valor no es correcto',
            'link.nullable' => 'El campo link personalizado es opcional',
            'link.string' => 'El valor no es correcto',
            'link_youtube.nullable' => 'El campo link youtube es opcional',
            'link_youtube.string' => 'El valor no es correcto',
            'email.nullable' => 'Este campo es opcional',
            'email.string' => 'El valor no es correcto',
            'email.max' => 'Solo se permiten 255 caracteres',
            'email.unique' => 'Este email ya está registrado',
            'description.nullable' => 'La descripción es opcional',
            'long_banner.nullable' => 'El banner largo es opcional',
            'long_banner.mimes' => 'Solo estas extensiones jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp son permitidas',
            'short_banner.nullable' => 'El banner corto es opcional',
            'short_banner.mimes' => 'Solo estas extensiones jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp son permitidas',
            'pdf.nullable' => 'El pdf es opcional',
            'pdf.mimes' => 'Solo esta extensión pdf es permitida',
            'active.required' => 'Este campo es requerido',
        ];
    }
}
