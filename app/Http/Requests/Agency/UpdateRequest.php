<?php

namespace App\Http\Requests\Agency;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    public function authorize()
    {
        $agency = $this->route('agency');
        return $this->user()->can('update', $agency);
    }

    public function rules()
    {
        $agency = $this->route('agency');
        $agencyId = is_object($agency) ? $agency->id : (int) $agency;

        return [
            'code' => 'nullable|string|max:30',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'nit' => 'nullable|string|max:30',
            'slogan' => 'nullable|string|max:255',
            'ceo_id' => 'nullable|exists:users,id',
            'type_agency_id' => 'nullable|exists:type_agencies,id',
            'bank_id' => 'nullable|exists:banks,id',
            'type_account_bank_id' => 'nullable|exists:type_accounts_banks,id',
            'account_number' => 'nullable|string|max:40',
            'contact_id' => 'nullable|exists:users,id',
            'country_id' => 'nullable|string|max:5|exists:countries,country_code',
            'state_id' => 'nullable|string|max:10|exists:states,state_code',
            'city_id' => 'nullable|string|max:10|exists:cities,city_code',
            'type_direction_id' => 'nullable|exists:type_directions,id',
            'headquarters' => 'nullable|string|max:255',
            'active' => 'nullable|string|in:Si,No',
            'complement' => 'nullable|string|max:120',
            'numeral' => 'nullable|string|max:100',
            'stripe' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
            'latitude' => 'nullable|string|max:100',
            'longitude' => 'nullable|string|max:100',
            'map_link' => 'nullable|string|max:1000',
            'map_code' => 'nullable|string|max:5000',
            'movil' => 'nullable|string|max:30',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|string|email|max:255|unique:agencies,email,' . $agencyId,
            'url' => 'nullable|string|max:255',
            'zipcode' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'long_logo' => 'nullable|file|cmi_image|max:20480',
            'short_logo' => 'nullable|file|cmi_image|max:20480',
            'rut' => 'nullable|file|cmi_image_or_doc:pdf|max:20480',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El nombre o razón social de la agencia es obligatorio.',
            'name.max' => 'El nombre no puede superar 255 caracteres.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.unique' => 'Este correo electrónico ya está registrado en otra agencia.',
            'account_number.max' => 'El número de cuenta no puede superar 40 caracteres.',
            'ceo_id.exists' => 'El gerente seleccionado no existe en el sistema.',
            'contact_id.exists' => 'El contacto seleccionado no existe en el sistema.',
            'country_id.exists' => 'El país seleccionado no es válido.',
            'state_id.exists' => 'El departamento seleccionado no es válido.',
            'city_id.exists' => 'La ciudad seleccionada no es válida.',
            'long_logo.cmi_image' => 'El logo principal debe ser una imagen válida (JPG, PNG, WEBP, SVG o DNG).',
            'short_logo.cmi_image' => 'El logo corto debe ser una imagen válida (JPG, PNG, WEBP, SVG o DNG).',
            'rut.cmi_image_or_doc' => 'El RUT debe ser un archivo PDF o imagen válida (JPG, PNG, WEBP, DNG).',
        ];
    }
}
