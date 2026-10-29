<?php

namespace App\Http\Requests\Status;
use App\Models\Status;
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
        return $this->user()->can('create', Status::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|unique:status|max:255',
            'slug' => 'required|max:255',
            'watermark' => 'nullable|mimes:jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp',
            'description' => 'nullable',
            'active' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El estado es requerido',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permiten 255 caracteres',
            'slug.required' => 'El prefijo es requerido',
            'slug.max' => 'Solo se permiten 255 caracteres',
            'description.nullable' => 'La descripción es opcional',
            'watermark.nullable' => 'La imagen es opcional',
            'watermark.mimes' => 'Solo estas extensiones jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp son permitidas',
            'active.required' => 'El activo es requerido',
        ];
    }
}
