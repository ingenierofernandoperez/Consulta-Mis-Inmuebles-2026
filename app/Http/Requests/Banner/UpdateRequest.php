<?php

namespace App\Http\Requests\Banner;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    public function authorize()
    {
        $banner = $this->route('banner');
        return $this->user()->can('update', $banner);
    }

    public function rules()
    {
        return [
            'code' => 'nullable|string|max:20',
            'name' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'type_banner_id' => 'required',
            'country_id' => 'required|string|max:3',
            'state_id' => 'required|string|max:3',
            'city_id' => 'required|string|max:6',
            'address' => 'nullable|string|max:500',
            'latitude' => 'nullable|string|max:100',
            'longitude' => 'nullable|string|max:100',
            'map_link' => 'nullable|string|max:255',
            'map_code' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|string|email|max:255',
            'url' => 'nullable|string',
            'link' => 'nullable|string',
            'link_youtube' => 'nullable|string',
            'description' => 'nullable|string|max:500',
            'long_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,bmp,svg,webp|max:2048',
            'short_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,bmp,svg,webp|max:2048',
            'pdf' => 'nullable|mimes:pdf|max:10000',
            'active' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El nombre del banner es obligatorio.',
            'type_banner_id.required' => 'Debe seleccionar un tipo de banner.',
            'long_banner.mimes' => 'El banner horizontal debe ser una imagen válida.',
            'short_banner.mimes' => 'El banner corto debe ser una imagen válida.',
        ];
    }
}
