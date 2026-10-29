<?php

namespace App\Http\Requests\Agency;
use App\Models\Agency;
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
        return $this->user()->can('create', Agency::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'code' => 'nullable|string|max:20',
            'name' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255',
            'nit' => 'nullable|string|max:20',
            'slogan' => 'nullable|string|max:100',
            'ceo_id ' => 'nullable', 'exists:users,id',
            'type_agency_id ' => 'nullable', 'exists:type_agencies,id',
            'type_service_id ' => 'nullable', 'exists:type_services,id',
            'bank_id ' => 'nullable', 'exists:banks,id',
            'type_account_bank_id ' => 'nullable', 'exists:type_accounts_banks,id',
            'account_number' => 'nullable|numeric|digits:16',
            'contact_id' => 'nullable', 'exists:users,id',
            'country_id' => 'nullable|string|max:3', 'exists:countries,id',
            'state_id' => 'nullable|string|max:3', 'exists:states,id',
            'city_id' => 'nullable|string|max:6', 'exists:cities,id',
            'type_direction_id' => 'nullable', 'exists:type_directions,id',
            'headquarters' => 'nullable',
            'complement' => 'string|max:100',
            'numeral' => 'string|max:100',
            'stripe' => 'string|max:100',
            'address' => 'string|max:500',
            'latitude' => 'string|max:100',
            'longitude' => 'string|max:100',
            'map_link' => 'nullable|string|max:255',
            'map_code' => 'nullable|string',
            'movil' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:20',
            'zipcode' => 'nullable|string',
            'email' => 'nullable|string|email|max:255|unique:agencies',
            'url' => 'nullable|string',
            'description' => 'nullable',
            'long_logo' => 'nullable|mimes:jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp',
            'short_logo' => 'nullable|mimes:jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp',
            'rut' => 'nullable|mimes:pdf',
        ];
    }

    public function messages()
    {
        return [
            'code.required' => 'El campo de código es opcional',
            'code.string' => 'El valor no es correcto',
            'code.max' => 'Solo se permiten 20 caracteres',
            'name.required' => 'El campo de nombre es requerido',
            'name.string' => 'El valor no es correcto',
            'name.max' => 'Solo se permiten 255 caracteres',
            'slug.required' => 'El campo de prefijo es requerido',
            'slug.string' => 'El valor no es correcto',
            'slug.max' => 'Solo se permiten 255 caracteres',
            'nit.required' => 'El campo de nit es requerido',
            'nit.string' => 'El valor no es correcto',
            'nit.max' => 'Solo se permiten 20 caracteres',
            'slogan.nullable' => 'El campo de eslogan es opcional',
            'slogan.string' => 'El valor no es correcto',
            'slogan.max' => 'Solo se permiten 100 caracteres',
            'ceo_id.required' => 'Este campo es requerido',
            'ceo_id.exists' => 'El CEO de la agencia no existe en nuestros registros',
            'type_agency_id.nullable' => 'Este campo es opcional',
            'type_agency_id.exists' => 'El tipo de agencia no existe en nuestros registros',
            'type_service_id.nullable' => 'Este campo es opcional',
            'type_service_id.exists' => 'El tipo de agencia no existe en nuestros registros',
            'contact_id.nullable' => 'Este campo es opcional',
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
            'type_direction_id.required' => 'Este campo es requerido',
            'complement.string' => 'El valor no es correcto',
            'complement.max' => 'Solo se permiten 100 caracteres',
            'numeral.string' => 'El valor no es correcto',
            'numeral.max' => 'Solo se permiten 100 caracteres',
            'stripe.string' => 'El valor no es correcto',
            'stripe.max' => 'Solo se permiten 100 caracteres',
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
            'movil.required' => 'Este campo es requerido',
            'movil.string' => 'El valor no es correcto',
            'movil.max' => 'Solo se permiten 20 caracteres',
            'phone.required' => 'Este campo es requerido',
            'phone.string' => 'El valor no es correcto',
            'phone.max' => 'Solo se permiten 20 caracteres',
            'url.nullable' => 'El campo sitio web es opcional',
            'url.string' => 'El valor no es correcto',
            'zipcode.nullable' => 'El campo código postal es opcional',
            'zipcode.string' => 'El valor no es correcto',
            'email.required' => 'Este campo es requerido',
            'email.string' => 'El valor no es correcto',
            'email.max' => 'Solo se permiten 255 caracteres',
            'email.unique' => 'Este email ya está registrado',
            'description.nullable' => 'La descripción es opcional',
            'long_logo.nullable' => 'El logo largo es opcional',
            'long_logo.mimes' => 'Solo estas extensiones jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp son permitidas',
            'short_logo.nullable' => 'El logo corto es opcional',
            'short_logo.mimes' => 'Solo estas extensiones jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp son permitidas',
            'rut.nullable' => 'El rut es opcional',
            'rut.mimes' => 'Solo esta extensión pdf es permitida',
        ];
    }
}
