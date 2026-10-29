<?php

namespace App\Http\Requests\SocialNetwork;
use App\Models\SocialNetwork;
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
        return $this->user()->can('create', SocialNetwork::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string|unique:social_networks|max:255',
            'username' => 'required|string|max:255',
            'url' => 'required|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El nombre es requerido',
            'name.string' => 'El formato no es válido',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres',
            'username.required' => 'El usuario es requerido',
            'username.string' => 'El formato no es válido',
            'username.max' => 'Solo se permite máximo 255 caracteres',
            'url.required' => 'La url es requerido',
            'url.string' => 'El formato no es válido',
            'url.max' => 'Solo se permite máximo 255 caracteres'
        ];
    }
}
