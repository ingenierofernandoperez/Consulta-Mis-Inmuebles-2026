<?php

namespace App\Http\Requests\User;
use Illuminate\support\Facades\Hash;
use Illuminate\Foundation\Http\FormRequest;

class ChangePasswordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $auth = $this->user();
        return $this->user()->can('update_password', $auth);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $contra = $this->user()->password;
        return [
            'old_password' => [
                'required',
                function ($attribute, $value, $fail)
                {
                    if(!Hash::check($value, $this->user()->password))
                    {
                        $fail('La contraseña no coincide');
                    }
                }
            ],
            'password' => 'required', 'string', 'min:8', 'confirmed'
        ];
    }

    public function messages()
    {
        return [
            'old_password.required' => 'La antigua contraseña es requerida',
            'old_password.string' => 'El valor no es correcto',
            'old_password.min' => 'Solo se permiten 8 caracteres mínimo',
            'old_password.confirmed' => 'La contraseña no ha sido confirmada',
        ];
    }
}
