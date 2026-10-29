<?php

namespace App\Http\Requests\Permission;
use App\Models\Permission;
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
        return $this->user()->can('create', Permission::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|max:255',
            'description' => 'nullable',
            'role_id' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El permiso es requerido',
            'description.nullable' => 'La descripción es opcional',
            'role_id.required' => 'El campo de rol es requerido',
        ];
    }
}
