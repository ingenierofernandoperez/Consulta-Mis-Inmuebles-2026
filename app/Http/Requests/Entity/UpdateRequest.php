<?php

namespace App\Http\Requests\Entity;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    public function authorize()
    {
        $entity = $this->route('entity');
        return $this->user()->can('update', $entity);
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'nit' => 'nullable|string|max:60',
            'type_entity_id' => 'required|exists:type_entities,id',
            'representative_name' => 'nullable|string|max:191',
            'representative_title' => 'nullable|string|max:150',
            'country_code' => 'nullable|string|max:10|exists:countries,country_code',
            'state_code' => 'nullable|string|max:10|exists:states,state_code',
            'city_code' => 'nullable|string|max:12|exists:cities,city_code',
            'neighborhood_code' => 'nullable|string|max:60',
            'type_direction_id' => 'nullable|exists:type_directions,id',
            'complement' => 'nullable|string|max:100',
            'numeral' => 'nullable|string|max:100',
            'stripe' => 'nullable|string|max:100',
            'additional' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:1000',
            'latitude' => 'nullable|string|max:60',
            'longitude' => 'nullable|string|max:60',
            'length' => 'nullable|string|max:60',
            'map_code' => 'nullable|string',
            'map_link' => 'nullable|string|max:1000',
            'contact_id' => 'nullable|exists:users,id',
            'phone' => 'nullable|string|max:120',
            'whatsapp' => 'nullable|string|max:60',
            'schedule' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
            'zipcode' => 'nullable|string|max:20',
            'email' => 'nullable|string|max:191',
            'description' => 'nullable|string',
            'active' => 'nullable|in:Si,No',
            'show_in_frontend' => 'nullable|in:Si,No',
            'logo' => 'nullable|file|max:8192',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El nombre de la entidad es obligatorio.',
            'type_entity_id.required' => 'Selecciona la categoría o tipo de entidad.',
            'type_entity_id.exists' => 'El tipo de entidad seleccionado no es válido.',
            'logo.max' => 'El logo no debe superar 8 MB.',
        ];
    }
}
