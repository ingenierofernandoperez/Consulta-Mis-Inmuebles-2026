<?php

namespace App\Http\Requests\Bank;

use App\Models\Bank;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    public function authorize()
    {
        $bank = $this->route('bank');
        if ($bank instanceof Bank) {
            return $this->user() && $this->user()->can('update', $bank);
        }
        return $this->user() && $this->user()->can('update', Bank::class);
    }

    public function rules()
    {
        $bankParam = $this->route('bank');
        $bankId = $bankParam instanceof Bank ? $bankParam->id : (int) $bankParam;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('banks', 'name')->ignore($bankId)->whereNull('deleted_at'),
            ],
            'code' => 'nullable|string|max:30',
            'entity_type' => 'nullable|string|max:40',
            'website' => 'nullable|url|max:255',
            'color' => 'nullable|string|max:20',
            'active' => 'nullable|in:Si,No',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:3072',
            'description' => 'nullable|string|max:2000',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El nombre de la entidad bancaria es requerido.',
            'name.unique' => 'Ya existe otra entidad bancaria activa con ese nombre.',
            'website.url' => 'El sitio web debe iniciar por https:// o http://.',
            'image.image' => 'El logo debe ser un archivo de imagen válido.',
            'image.mimes' => 'Solo se permiten logos en formato PNG, JPG, JPEG, WEBP, GIF o SVG.',
            'image.max' => 'El logo no debe superar 3 MB.',
        ];
    }
}
