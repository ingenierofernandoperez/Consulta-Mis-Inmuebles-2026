<?php

namespace App\Http\Requests\User;
use App\Models\User;
use Illuminate\Support\Facades\Route;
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
        return $this->user()->can('create', User::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'role' => 'required',
            'name' => 'required|string|max:60',
            'last_name' => 'required|string|max:60',
            'fullname' => 'nullable|string|max:120',
            'dob' => 'required',
            'code' => 'nullable|string',
            'gender_id' => 'required', 'exists:genders,id',
            'email' => 'required|string|email|unique:users,email|max:255',
            'email_two' => 'nullable|string|email|unique:users,email_two|max:255',
            'phone' => 'required|string|max:20',
            'is_whatsapp' => 'required',
            'phone_two' => 'nullable|string|max:20',
            'is_whatsapp_two' => 'nullable',
            'type_people_id' => 'required', 'exists:type_people,id',
            'type_document_id' => 'required', 'exists:type_documents,id',
            'document' => 'required|numeric|unique:users,document',
            'currency_id' => 'nullable', 'exists:currencies,id',
            'type_account_bank_id' => 'nullable', 'exists:type_accounts_banks,id',
            'bank_account_number' => 'nullable|numeric|unique:users,document',
            'in_whose_name' => 'nullable',
            'country_id' => 'required|string|max:3', 'exists:countries,id',
            'state_id' => 'required|string|max:3', 'exists:states,id',
            'city_id' => 'required|string|max:6', 'exists:cities,id',
            'type_direction_id' => 'required', 'exists:type_directions,id',
            'complement' => 'required|string|max:100',
            'numeral' => 'required|string|max:100',
            'stripe' => 'required|string|max:100',
            'neighborhood_id' => 'nullable',
            'additional' => 'nullable|string|max:255',
            'fulladdress' => 'nullable|string|max:255',
            'zipcode' => 'nullable|numeric|min:5',
            'description' => 'nullable|string',
            'online' => 'nullable|numeric',
            'active' => 'required',
            'password' => 'required|string|min:8|confirmed',
            'photo' => 'nullable|mimes:jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp',
        ];
    }

    public function messages()
    {
        return [
            'role.required' => 'El rol es requerido',
            'name.required' => 'Los nombres son requeridos',
            'name.string' => 'El valor no es correcto',
            'name.max' => 'Solo se permiten 60 caracteres',
            'last_name.required' => 'Los apellidos son requeridos',
            'last_name.string' => 'El valor no es correcto',
            'last_name.max' => 'Solo se permiten 60 caracteres',
            'fullname.nullable' => 'Los nombres y apellidos son opcionales',
            'fullname.string' => 'El valor no es correcto',
            'fullname.max' => 'Solo se permiten 120 caracteres',
            'dob.required' => 'La fecha de nacimiento es requerida',
            'code.nullable' => 'El código es opcional',
            'code.string' => 'El valor no es correcto',
            'email.required' => 'El email particular es requerido',
            'email.string' => 'El valor no es correcto',
            'email.max' => 'Solo se permiten 255 caracteres',
            'email_two.nullable' => 'El email corporativo es opcional',
            'email_two.string' => 'El valor no es correcto',
            'email_two.max' => 'Solo se permiten 255 caracteres',
            'email_two.unique' => 'Este email opcional ya está registrado',
            'phone.required' => 'El celular particular es requerido',
            'phone.string' => 'El valor no es correcto',
            'phone.max' => 'Solo se permiten 20 caracteres',
            'is_whatsapp.required' => 'Es Whatsapp de celular particular es requerido',
            'phone_two.nullable' => 'El celular corporativo es opcional',
            'phone_two.string' => 'El valor no es correcto',
            'phone_two.max' => 'Solo se permiten 20 caracteres',
            'is_whatsapp_two.nullable' => 'Es Whatsapp de celular corporativo es opcional',
            'gender_id.required' => 'El género es requerido',
            'neighborhood_id.nullable' => 'El barrio es opcional',
            'type_document_id.required' => 'El tipo de documento es requerido',
            'type_people_id.required' => 'El tipo de persona es requerido',
            'document.required' => 'El número de documento es requerido',
            'document.numeric' => 'El valor no es correcto',
            'country_id.required' => 'El país de domicilio es requerido',
            'country_id.string' => 'El valor no es correcto',
            'country_id.max' => 'Solo se permiten 3 caracteres',
            'state_id.required' => 'El departamento de domicilio es requerido',
            'state_id.string' => 'El valor no es correcto',
            'state_id.max' => 'Solo se permiten 3 caracteres',
            'city_id.required' => 'La ciudad de domicilio es requerida',
            'city_id.string' => 'El valor no es correcto',
            'city_id.max' => 'Solo se permiten 6 caracteres',
            'type_direction_id.required' => 'El tipo de dirección es requerido',
            'complement.required' => 'El complemento es requerido',
            'complement.string' => 'El valor no es correcto',
            'complement.max' => 'Solo se permiten 100 caracteres',
            'numeral.required' => 'El numeral es requerido',
            'numeral.string' => 'El valor no es correcto',
            'numeral.max' => 'Solo se permiten 100 caracteres',
            'stripe.required' => 'La raya es requerida',
            'stripe.string' => 'El valor no es correcto',
            'stripe.max' => 'Solo se permiten 100 caracteres',
            'additional.nullable' => 'La dirección de domicilio es requerida',
            'additional.string' => 'El valor no es correcto',
            'additional.max' => 'Solo se permiten 255 caracteres',
            'fulladdress.nullable' => 'La dirección compacta es opcional',
            'fulladdress.string' => 'El valor no es correcto',
            'fulladdress.max' => 'Solo se permiten 255 caracteres',
            'zipcode.nullable' => 'El código postal es opcional',
            'zipcode.numeric' => 'El valor no es correcto',
            'zipcode.min' => 'Solo se permiten mínimo 5 números',
            'description.nullable' => 'La descripción es opcional',
            'description.string' => 'El valor no es correcto',
            'online.nullable' => 'El estado online es opcional',
            'online.string' => 'El valor no es correcto',
            'active.required' => 'El estado activo es requerido',
            'password.required' => 'La nueva contraseña es requerida',
            'password.string' => 'El valor no es correcto',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres',
            'password.confirmed' => 'Las contraseñas no coinciden',
            'photo.nullable' => 'La foto es opcional',
            'photo.mimes' => 'Solo están permitidas estas extensiones jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp son permitidas',
        ];
    }
}
