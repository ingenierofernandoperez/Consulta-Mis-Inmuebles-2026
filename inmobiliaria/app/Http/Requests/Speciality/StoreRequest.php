<?php

namespace App\Http\Requests\Speciality;
use App\Models\Speciality;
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
        return $this->user()->can('create',Speciality::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|unique:specialities|max:255',
            'description' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El campo de especialidad es requerida',
            'name.unique' => 'La especialidad ya está en uso',
            'name.max' => 'Solo se permiten 255 caracteres',
            'description.nullable' => 'La descripción es opcional',
        ];
    }
}
