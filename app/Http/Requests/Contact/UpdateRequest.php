<?php
namespace App\Http\Requests\Contact;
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
        $contact = $this->route('contact');
        return $this->user()->can('update', $contact);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'type_form_id' => 'nullable|exists:type_forms,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|numeric',
            'email' => 'required|string|max:100',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'address_ip' => 'nullable|string',
            'redirect' => 'nullable|string|max:100',
            'accepted' => 'required|accepted',
            'active' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'type_form_id.required' => 'Este campo es requerido',
            'type_form_id.exists' => 'El tipo de formulario no existe en nuestros registros',
            'name.required' => 'El campo de nombre es requerido',
            'name.string' => 'El valor no es correcto',
            'name.max' => 'Solo se permiten 255 caracteres',
            'phone.required' => 'El campo de teléfono es requerido',
            'phone.numeric' => 'El valor no es correcto',
            'email.required' => 'El campo de email es requerido',
            'email.string' => 'El valor no es correcto',
            'email.max' => 'Solo se permiten 100 caracteres',
            'subject.required' => 'El campo de asunto es requerido',
            'subject.string' => 'El valor no es correcto',
            'subject.max' => 'Solo se permiten 255 caracteres',
            'message.required' => 'El campo de mensaje es requerido',
            'message.string' => 'El valor no es correcto',
            'address_ip.required' => 'El campo de dirección ip es requerido',
            'address_ip.string' => 'El valor no es correcto',
            'redirect.required' => 'El campo de redirección es requerido',
            'redirect.string' => 'El valor no es correcto',
            'redirect.max' => 'Solo se permiten 100 caracteres',
            'accepted.required' => 'Favor lea las políticas y si le parece acepte para poder enviar formulario',
            'active.required' => 'El campo de activo es requerido',
        ];
    }
}
