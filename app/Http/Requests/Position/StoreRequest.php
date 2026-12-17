<?php

namespace App\Http\Requests\Position;
use App\Models\Position;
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
        return $this->user()->can('create',Position::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string|unique:positions,name|max:255',
            'description' => 'nullable|string',
            'active' => 'nullable|in:Si,No',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El campo de cargo es requerido',
            'name.unique' => 'El cargo ya está en uso',
            'name.max' => 'Solo se permiten 255 caracteres',
            'description.nullable' => 'La descripción es opcional',
        ];
    }
}
