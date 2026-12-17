<?php

namespace App\Http\Requests\Speciality;
use App\Models\Speciality;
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
        $speciality = $this->route('speciality');
        return $this->user()->can('update', $speciality);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $specialityId = optional($this->route('speciality'))->id;
        return [
            'name' => 'required|string|unique:specialities,name,' . $specialityId . '|max:255',
            'description' => 'nullable|string',
            'active' => 'nullable|in:Si,No',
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
