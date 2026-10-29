<?php

namespace App\Http\Requests\Index;

use App\Models\Index;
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
        return $this->user()->can('create', Index::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'type_form_id' => 'nullable', 'exists:type_forms,id',
            'property_id' => 'nullable', 'exists:properties,id',
            'agency_id' => 'nullable', 'exists:agencies,id',
            'agent_id' => 'nullable', 'exists:users,id',
            'ceo_id' => 'nullable', 'exists:users,id',
            'name' => 'nullable|string|max:255',
            'phone' => 'nullable|numeric',
            'email' => 'nullable|string|max:100',
            'subject' => 'nullable|string|max:255',
            'message' => 'nullable|string',
            'address_ip' => 'nullable|string',
            'redirect' => 'nullable|string|max:100',
            'active' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'type_form_id.nullable' => 'Este campo es requerido',
            'type_form_id.exists' => 'El tipo de formulario no existe en nuestros registros',
            'name.nullable' => 'El campo de nombre es requerido',
            'name.string' => 'El valor no es correcto',
            'name.max' => 'Solo se permiten 255 caracteres',
            'phone.nullable' => 'El campo de teléfono es requerido',
            'phone.numeric' => 'El valor no es correcto',
            'email.nullable' => 'El campo de email es requerido',
            'email.string' => 'El valor no es correcto',
            'email.max' => 'Solo se permiten 100 caracteres',
            'subject.nullable' => 'El campo de asunto es requerido',
            'subject.string' => 'El valor no es correcto',
            'subject.max' => 'Solo se permiten 255 caracteres',
            'message.nullable' => 'El campo de mensaje es requerido',
            'message.string' => 'El valor no es correcto',
            'address_ip.nullable' => 'El campo de dirección ip es requerido',
            'address_ip.string' => 'El valor no es correcto',
            'redirect.nullable' => 'El campo de redirección es requerido',
            'redirect.string' => 'El valor no es correcto',
            'redirect.max' => 'Solo se permiten 100 caracteres',
            'active.nullable' => 'El campo de activo es requerido',
        ];
    }
}
