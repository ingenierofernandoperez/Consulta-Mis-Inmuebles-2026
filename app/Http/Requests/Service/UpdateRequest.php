<?php

namespace App\Http\Requests\Service;

use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    public function authorize()
    {
        $service = $this->route('service');
        if ($service instanceof Service) {
            return $this->user() && $this->user()->can('update', $service);
        }
        return $this->user() && $this->user()->can('update', Service::class);
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'type_service_id' => 'nullable|exists:type_services,id',
            'type_period_id' => 'nullable|exists:type_periods,id',
            'sale_price' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:6144',
            'file' => 'nullable|mimes:pdf|max:12288',
            'description' => 'nullable|string',
            'active' => 'nullable|in:Si,No',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El nombre del servicio es requerido.',
            'type_service_id.exists' => 'El tipo de servicio seleccionado no existe.',
            'image.mimes' => 'Solo se permiten imágenes PNG, JPG, JPEG, WEBP, GIF o SVG.',
            'file.mimes' => 'El documento adjunto debe ser PDF.',
        ];
    }
}
