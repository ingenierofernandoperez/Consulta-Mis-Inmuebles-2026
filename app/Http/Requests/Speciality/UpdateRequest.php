<?php

namespace App\Http\Requests\Speciality;

use App\Models\Speciality;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    public function authorize()
    {
        $speciality = $this->route('speciality');
        if (!($speciality instanceof Speciality)) {
            $speciality = Speciality::withTrashed()->find($speciality);
        }
        return $this->user() && $speciality && $this->user()->can('update', $speciality);
    }

    public function rules()
    {
        $speciality = $this->route('speciality');
        $specialityId = $speciality instanceof Speciality ? $speciality->id : $speciality;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('specialities', 'name')
                    ->ignore($specialityId)
                    ->whereNull('deleted_at'),
            ],
            'description' => 'nullable|string|max:65000',
            'active' => 'nullable|in:Si,No',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El nombre de la especialidad es obligatorio.',
            'name.unique' => 'Ya existe otra especialidad activa con este nombre.',
            'name.max' => 'El nombre no puede superar los 255 caracteres.',
            'description.max' => 'La descripción es demasiado extensa.',
        ];
    }
}
