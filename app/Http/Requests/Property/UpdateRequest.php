<?php

namespace App\Http\Requests\Property;
use App\Models\Property;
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
        $property = $this->route('property');
        return $this->user()->can('update', $property);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'code' => 'required|string|max:20|unique:properties,code,' . $this->route('property')->id,
            'enrollment' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255',
            'exclusive' => 'nullable', // Ajustado para evitar bloqueos
            'featured' => 'nullable',
            'furnished' => 'nullable',
            'negotiable' => 'nullable',
            'category_id' => 'required', 'exists:categories,id',
            'zone_id' => 'required', 'exists:zones,id',
            'currency_id' => 'required', 'exists:currencies,id',
            'stratum_id' => 'required', 'exists:stratums,id',
            'status_id' => 'required', 'exists:statuss,id',
            'condition_id' => 'required', 'exists:conditions,id',
            'agent_id' => 'nullable', 'exists:users,id',
            'referer_id' => 'nullable', 'exists:users,id',
            'owner_id' => 'nullable', 'exists:users,id',

            'floors' => 'nullable|numeric',
            'creator_id' => 'nullable', 'exists:users,id',
            'accepted' => 'nullable',

            'bedrooms' => 'nullable|numeric',
            'bathrooms' => 'nullable|numeric',
            'garages' => 'nullable|numeric',
            'country_code' => 'required|max:3', 'exists:countries,country_code',
            'state_code' => 'required|max:3', 'exists:states,state_code',
            'city_code' => 'required|max:6', 'exists:cities,city_code',
            'type_direction_id' => 'nullable', 'exists:type_directions,id',
            'complement' => 'nullable|string|max:100',
            'numeral' => 'nullable|string|max:100',
            'stripe' => 'nullable|string|max:100',
            'neighborhood_id' => 'nullable', 'exists:neighborhoods,id',
            'type_complex_id' => 'nullable', 'exists:type_complexes,id',
            'complex_code' => 'nullable', 'exists:complexes,complex_code',
            'additional' => 'nullable|string',
            'address' => 'nullable|string',
            'zipcode' => 'nullable|numeric',
            'sale_price' => 'nullable|numeric',
            'sale_price_old' => 'nullable|numeric',
            'sale_price_range' => 'nullable|numeric',
            'rental_price' => 'nullable|numeric',
            'rental_price_old' => 'nullable|numeric',
            'rental_price_range' => 'nullable|numeric',
            'administration_price' => 'nullable|numeric',
            'swap_price' => 'nullable|numeric',
            'latitude' => 'nullable|string|max:60',
            'longitude' => 'nullable|string|max:60',
            'map_link' => 'nullable|string',
            'map_code' => 'nullable|string',
            'area' => 'nullable|numeric',
            'built_area' => 'nullable|numeric',
            'total_area' => 'required|numeric',
            'type_area_id' => 'required', 'exists:type_areas,id',
            'antiquity' => 'required|numeric',
            'internal_attributes' => 'nullable',
            'external_attributes' => 'nullable',
            'industry_attributes' => 'nullable',
            'entities' => 'nullable',
            'description' => 'nullable|string',
            'inventory' => 'nullable|string',
            'requirements' => 'nullable|string',
            'concept' => 'nullable|string',
            'private_notes' => 'nullable|string',
            'views' => 'nullable|numeric',
            'stars' => 'nullable|numeric',
            'rating' => 'nullable',
            'main_document' => 'nullable|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,html,zip,rar|max:50048',
            'documents' => 'nullable',
            'main_photo' => 'nullable|mimes:jpeg,png,jpg,gif,jfif,bmp,svg,webp,tiff,wbmp,avif,heic|max:51200',
            'photos' => 'nullable|array',
            'photos.*' => 'nullable|mimes:jpeg,png,jpg,gif,jfif,bmp,svg,webp,tiff,wbmp,avif,heic|max:51200',
            'main_plan' => 'nullable|mimes:jpeg,png,jpg,gif,jfif,bmp,svg,webp,tiff,wbmp,avif,heic|max:51200',
            'plans' => 'nullable',
            'main_audio' => 'nullable|mimes:mp3,wav,wave,wmv,wma,ogg|max:15048',
            'audios' => 'nullable',
            'main_video' => 'nullable|mimes:mp4,mpg,mpeg,wmv,mov,avi|max:50048',
            'videos' => 'nullable',
            'link_youtube' => 'nullable|string',
            'link_facebook' => 'nullable|string',
            'title_flag' => 'required',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'accepted' => 'nullable',
            'editor_id' => 'required', 'exists:users,id',
            'deleter_id' => 'nullable', 'exists:users,id',
        ];
    }

    public function messages()
    {
        return [
            // (Tus mensajes se mantienen igual)
            'code.required' => 'El código es automático y requerido',
            'code.max' => 'Solo se permiten 100 caracteres',
            'code.unique' => 'El código ya está registrado',

            'antiquity.required' => 'El año de construcción es requerido',
            'category_id.required' => 'La categoría es requerida',
            'zone_id.required' => 'La zona es requerida',
            'currency_id.required' => 'La moneda es requerida',
            'stratum_id.required' => 'El estrato es requerido',
            'status_id.required' => 'El estado es requerido',
            'condition_id.required' => 'La condición es requerida',
            'country_code.required' => 'El país es requerido',
            'state_code.required' => 'El departamento es requerido',
            'city_code.required' => 'La ciudad es requerida',
            'editor_id.required' => 'El usuario editor es requerido',
        ];
    }
}
