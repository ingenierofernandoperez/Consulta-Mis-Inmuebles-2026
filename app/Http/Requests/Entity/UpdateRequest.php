<?php

namespace App\Http\Requests\Entity;
use App\Models\Entity;
use App\Models\User;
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
        $entity = $this->route('entity');
        return $this->user()->can('update', $entity);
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
            'nit' => 'nullable|string|max:20',
            'entity_code' => 'nullable|string|max:255|unique:entities,entity_code,' . $this->route('entity')->id,
            'type_entity_id' => 'nullable|max:3', 'exists:type_entities,id',
            'country_code' => 'required|max:3', 'exists:countries,country_code',
            'state_code' => 'required|max:3', 'exists:states,state_code',
            'city_code' => 'required|max:6', 'exists:cities,city_code',
            'type_direction_id' => 'nullable|max:3', 'exists:type_directions,id',
            'complement' => 'nullable|string|max:100',
            'numeral' => 'nullable|string|max:100',
            'stripe' => 'nullable|string|max:100',
            'additional' => 'nullable|string|max:255',
            'neighborhood_id' => 'nullable', 'exists:neighborhoods,id',
            'address' => 'required|string',
            'latitude' => 'nullable|string|max:60',
            'longitude' => 'nullable|string|max:60',
            'map_code' => 'nullable|string',
            'map_link' => 'nullable|string',
            'contact_id' => 'nullable', 'exists:users,id',
            'phone' => 'nullable|string',
            'url' => 'nullable|string',
            'zipcode' => 'nullable|string|max:20',
            'email' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|mimes:jpg,jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp,avif|max:20048',
            'active' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El nombre de la entidad es requerido',
            'name.max' => 'Solo se permiten 255 caracteres',
            'name.string' => 'El valor no es correcto',
            'nit.nullable' => 'El nit de la entidad es opcional',
            'nit.max' => 'Solo se permiten 20 caracteres',
            'nit.string' => 'El valor no es correcto',
            'entity_code.nullable' => 'El código de la entidad es opcional',
            'entity_code.max' => 'Solo se permiten 255 caracteres',
            'entity_code.unique' => 'El código del inmueble ya está registrado',
            'entity_code.string' => 'El valor no es correcto',
            'type_entity_id.nullable' => 'El tipo de la entidad es opcional',
            'country_code.required' => 'El código del país es requerido',
            'country_code.max' => 'Solo se permiten 3 caracteres',
            'state_code.required' => 'El código del departamento es requerido',
            'state_code.max' => 'Solo se permiten 3 caracteres',
            'city_code.required' => 'El código de la ciudad es requerido',
            'city_code.max' => 'Solo se permiten 6 caracteres',
            'type_direction_id.nullable' => 'El tipo de dirección es opcional',
            'complement.nullable' => 'El complemento es opcional',
            'numeral.nullable' => 'El numeral es opcional',
            'stripe.nullable' => 'El guión es opcional',
            'additional.nullable' => 'El adicional es opcional',
            'neighborhood_id.nullable' => 'El barrio es opcional',
            'address.required' => 'La dirección es requerida',
            'latitude.nullable' => 'La latitud es opcional',
            'longitude.nullable' => 'La longitud es opcional',
            'map_code.nullable' => 'El código de mapa es opcional',
            'map_link.nullable' => 'El link de mapa es opcional',
            'contact_id.nullable' => 'El contacto es opcional',
            'phone.nullable' => 'El télefono es opcional',
            'url.nullable' => 'El sitio web es opcional',
            'zipcode.nullable' => 'El código postal es opcional',
            'email.nullable' => 'El email es opcional',
            'description.nullable' => 'La dirección es opcional',
            'logo.nullable' => 'La foto principal es opcional',
            'logo.mimes' => 'Solo estas extensiones .jpg,.jpeg,.png,.jpg,.gif,.bmp,.svg,.webp,.tiff,.wbmp,.avif son permitidas',
            'logo.max' => 'El tamaño máximo del logo es de 50MB',
            'active.required' => 'El activo es requerido',
        ];
    }
}
