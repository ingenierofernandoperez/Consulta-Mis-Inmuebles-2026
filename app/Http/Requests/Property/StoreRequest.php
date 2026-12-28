<?php

namespace App\Http\Requests\Property;

use App\Models\Property;
use App\Models\Status;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->can('create', Property::class);
    }

    protected function prepareForValidation()
    {
        $numericMoneyFields = [
            'sale_price',
            'sale_price_old',
            'sale_price_range',
            'rental_price',
            'rental_price_old',
            'rental_price_range',
            'administration_price',
            'swap_price',
        ];

        $cleaned = [];

        foreach ($numericMoneyFields as $field) {
            if ($this->has($field)) {
                $raw = $this->input($field);
                if ($raw === null || trim((string) $raw) === '') {
                    $cleaned[$field] = 0;
                } else {
                    $digits = preg_replace('/[^\d]/', '', (string) $raw);
                    $cleaned[$field] = $digits === '' ? 0 : $digits;
                }
            }
        }

        $nullableForeignKeys = [
            'neighborhood_code',
            'neighborhood_id',
            'type_complex_id',
            'complex_code',
            'type_direction_id',
            'agent_id',
            'referer_id',
            'owner_id',
            'tenant_id',
            'debtor_id',
        ];

        foreach ($nullableForeignKeys as $field) {
            if ($this->has($field) && trim((string) $this->input($field)) === '') {
                $cleaned[$field] = null;
            }
        }

        // Sincronizar listados múltiples de personas con el ID principal escalar (compatibilidad total)
        foreach (Property::extendedPeopleMap() as $cols) {
            $arrCol = $cols['array'];
            $scalarCol = $cols['scalar'];
            if ($this->has($arrCol)) {
                $rawArr = (array) $this->input($arrCol, []);
                $ids = [];
                foreach ($rawArr as $v) {
                    if (is_numeric($v) && (int) $v > 0) {
                        $ids[] = (int) $v;
                    }
                }
                $ids = array_values(array_unique($ids));
                $cleaned[$arrCol] = $ids;
                $cleaned[$scalarCol] = $ids[0] ?? null;
            } elseif ($this->filled($scalarCol) && is_numeric($this->input($scalarCol))) {
                $cleaned[$arrCol] = [(int) $this->input($scalarCol)];
            }
        }

        if ($this->has('code') && $this->input('code') !== null) {
            $cleaned['code'] = trim((string) $this->input('code'));
        }

        if (!$this->filled('creator_id') && $this->user()) {
            $cleaned['creator_id'] = $this->user()->id;
        }

        // Coherencia automática según Estado de Gestión (Solo Arriendo / Solo Venta / Vendo y Arriendo)
        // Usar 0 (nunca NULL) en columnas de precio porque en MySQL son NOT NULL
        $opMode = Status::classifyById($this->input('status_id'));
        if ($opMode === 'sale') {
            $cleaned['rental_price'] = 0;
            $cleaned['rental_price_old'] = 0;
            $cleaned['rental_price_range'] = 0;
            $cleaned['admin_included'] = 'No';
            $cleaned['utilities_included'] = 'No';
            $cleaned['short_term_rental'] = 'No';
            $cleaned['tenant_id'] = null;
            $cleaned['tenants_ids'] = [];
            $cleaned['debtor_id'] = null;
            $cleaned['debtors_ids'] = [];
        } elseif ($opMode === 'rental') {
            $cleaned['sale_price'] = 0;
            $cleaned['sale_price_old'] = 0;
            $cleaned['sale_price_range'] = 0;
            $cleaned['swap_price'] = 0;
            $cleaned['accepts_financing'] = 'No';
            $cleaned['accepts_swap'] = 'No';
            $cleaned['is_new_project'] = 'No';
            $cleaned['deed_ready'] = 'No';
            $cleaned['valid_appraisal'] = 'No';
        }

        if (!empty($cleaned)) {
            $this->merge($cleaned);
        }
    }

    public function rules()
    {
        $opMode = Status::classifyById($this->input('status_id'));
        $salePriceRule = in_array($opMode, ['sale', 'both'], true) ? 'required|numeric|gt:0' : 'nullable|numeric|min:0';
        $rentalPriceRule = in_array($opMode, ['rental', 'both'], true) ? 'required|numeric|gt:0' : 'nullable|numeric|min:0';

        return [
            'code' => 'required|string|max:100|unique:properties,code',
            'enrollment' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255',
            'exclusive' => 'required|in:Si,No',
            'featured' => 'required|in:Si,No',
            'furnished' => 'required|in:Si,No',
            'negotiable' => 'required|in:Si,No',
            'admin_included' => 'nullable|in:Si,No',
            'discounted' => 'nullable|in:Si,No',
            'has_deposit' => 'nullable|in:Si,No',
            'pets_allowed' => 'nullable|in:Si,No',
            'coexistence_manual' => 'nullable|in:Si,No',
            'utilities_included' => 'nullable|in:Si,No',
            'private_security' => 'nullable|in:Si,No',
            'accepts_financing' => 'nullable|in:Si,No',
            'accepts_swap' => 'nullable|in:Si,No',
            'immediate_delivery' => 'nullable|in:Si,No',
            'is_new_project' => 'nullable|in:Si,No',
            'short_term_rental' => 'nullable|in:Si,No',
            'deed_ready' => 'nullable|in:Si,No',
            'valid_appraisal' => 'nullable|in:Si,No',
            'shared_commission' => 'nullable|in:Si,No',
            'category_id' => 'required|exists:categories,id',
            'zone_id' => 'required|exists:zones,id',
            'currency_id' => 'required|exists:currencies,id',
            'stratum_id' => 'required|exists:stratums,id',
            'status_id' => 'required|exists:status,id',
            'condition_id' => 'required|exists:conditions,id',
            'agent_id' => 'required|exists:users,id',
            'referer_id' => 'nullable|exists:users,id',
            'owner_id' => 'nullable|exists:users,id',
            'tenant_id' => 'nullable|exists:users,id',
            'debtor_id' => 'nullable|exists:users,id',
            'agents_ids' => 'nullable|array',
            'agents_ids.*' => 'integer|exists:users,id',
            'owners_ids' => 'nullable|array',
            'owners_ids.*' => 'integer|exists:users,id',
            'referers_ids' => 'nullable|array',
            'referers_ids.*' => 'integer|exists:users,id',
            'tenants_ids' => 'nullable|array',
            'tenants_ids.*' => 'integer|exists:users,id',
            'debtors_ids' => 'nullable|array',
            'debtors_ids.*' => 'integer|exists:users,id',
            'floors' => 'nullable|numeric|min:0|max:200',
            'bedrooms' => 'nullable|numeric|min:0|max:200',
            'bathrooms' => 'nullable|numeric|min:0|max:200',
            'garages' => 'nullable|numeric|min:0|max:200',
            'country_code' => 'required|string|max:3|exists:countries,country_code',
            'state_code' => 'required|string|max:3|exists:states,state_code',
            'city_code' => 'required|string|max:6|exists:cities,city_code',
            'neighborhood_code' => 'nullable|string|max:60|exists:neighborhoods,neighborhood_code',
            'neighborhood_id' => 'nullable|exists:neighborhoods,id',
            'type_complex_id' => 'nullable|exists:type_complexes,id',
            'complex_code' => 'nullable|string|max:60|exists:complexes,complex_code',
            'type_direction_id' => 'nullable|exists:type_directions,id',
            'complement' => 'nullable|string|max:100',
            'numeral' => 'nullable|string|max:100',
            'stripe' => 'nullable|string|max:100',
            'additional' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'zipcode' => 'nullable|numeric',
            'sale_price' => $salePriceRule,
            'sale_price_old' => 'nullable|numeric|min:0',
            'sale_price_range' => 'nullable|numeric|min:0',
            'rental_price' => $rentalPriceRule,
            'rental_price_old' => 'nullable|numeric|min:0',
            'rental_price_range' => 'nullable|numeric|min:0',
            'administration_price' => 'nullable|numeric|min:0',
            'swap_price' => 'nullable|numeric|min:0',
            'latitude' => 'nullable|string|max:60',
            'longitude' => 'nullable|string|max:60',
            'map_link' => 'nullable|string',
            'map_code' => 'nullable|string',
            'area' => 'nullable|numeric|min:0',
            'built_area' => 'nullable|numeric|min:0',
            'total_area' => 'required|numeric|min:0',
            'type_area_id' => 'required|exists:type_areas,id',
            'antiquity' => 'required|numeric|min:1000|max:' . (date('Y') + 5),
            'internal_attributes' => 'nullable|array',
            'external_attributes' => 'nullable|array',
            'industry_attributes' => 'nullable|array',
            'entities' => 'nullable|array',
            'public_services' => 'nullable|array',
            'public_services.*.id' => 'nullable|integer',
            'public_services.*.service_type' => 'nullable|string|max:40',
            'public_services.*.provider_entity_id' => 'nullable|integer',
            'public_services.*.provider_name' => 'nullable|string|max:180',
            'public_services.*.account_code' => 'nullable|string|max:100',
            'public_services.*.meter_number' => 'nullable|string|max:80',
            'public_services.*.meter_type' => 'nullable|string|max:40',
            'public_services.*.stratum_or_tariff' => 'nullable|string|max:60',
            'public_services.*.holder_name' => 'nullable|string|max:160',
            'public_services.*.responsible_party' => 'nullable|string|max:60',
            'public_services.*.billing_cycle' => 'nullable|string|max:40',
            'public_services.*.due_day' => 'nullable|string|max:40',
            'public_services.*.average_monthly_cost' => 'nullable|string|max:30',
            'public_services.*.payment_status' => 'nullable|string|max:50',
            'public_services.*.last_reading' => 'nullable|string|max:80',
            'public_services.*.provider_phone' => 'nullable|string|max:80',
            'public_services.*.payment_portal_url' => 'nullable|string|max:255',
            'public_services.*.notes' => 'nullable|string|max:1000',
            'description' => 'nullable|string',
            'inventory' => 'nullable|string',
            'requirements' => 'nullable|string',
            'views' => 'nullable|numeric',
            'stars' => 'nullable|numeric',
            'rating' => 'nullable',
            'active' => 'required|in:Si,No',
            'concept' => 'nullable|string',
            'private_notes' => 'nullable|string',
            'main_document' => 'nullable|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,html,zip,rar|max:51200',
            'documents' => 'nullable|array',
            'documents.*' => 'nullable|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,html,zip,rar|max:51200',
            'main_photo' => 'required|file|cmi_image|max:51200',
            'photos' => 'nullable|array',
            'photos.*' => 'nullable|file|cmi_image|max:51200',
            'order' => 'nullable',
            'main_plan' => 'nullable|file|cmi_image|max:51200',
            'plans' => 'nullable|array',
            'plans.*' => 'nullable|file|cmi_image|max:51200',
            'main_audio' => 'nullable|mimes:mp3,wav,wave,wmv,wma,ogg,m4a|max:20480',
            'audios' => 'nullable|array',
            'audios.*' => 'nullable|mimes:mp3,wav,wave,wmv,wma,ogg,m4a|max:20480',
            'main_video' => 'nullable|mimes:mp4,mpg,mpeg,wmv,mov,avi,webm,mkv|max:51200',
            'videos' => 'nullable|array',
            'videos.*' => 'nullable|mimes:mp4,mpg,mpeg,wmv,mov,avi,webm,mkv|max:51200',
            'link_youtube' => 'nullable|string|max:500',
            'link_facebook' => 'nullable|string|max:500',
            'title_flag' => 'required|in:Si,No',
            'auto_title_style' => 'nullable|in:persuasive,premium,opportunity,seo',
            'title' => 'required_if:title_flag,Si|nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'accepted' => 'nullable',
            'creator_id' => 'nullable|exists:users,id',
            'editor_id' => 'nullable|exists:users,id',
            'deleter_id' => 'nullable|exists:users,id',
        ];
    }

    public function messages()
    {
        return [
            'code.required' => 'El código del inmueble es requerido.',
            'code.max' => 'El código solo permite hasta 100 caracteres.',
            'code.unique' => 'Este código de inmueble ya está registrado.',
            'exclusive.required' => 'Indica si el inmueble es exclusivo.',
            'featured.required' => 'Indica si el inmueble es destacado.',
            'furnished.required' => 'Indica si el inmueble está amoblado.',
            'negotiable.required' => 'Indica si el precio es negociable.',
            'category_id.required' => 'La categoría es requerida.',
            'category_id.exists' => 'La categoría seleccionada no es válida.',
            'zone_id.required' => 'La zona es requerida.',
            'zone_id.exists' => 'La zona seleccionada no es válida.',
            'currency_id.required' => 'La moneda es requerida.',
            'currency_id.exists' => 'La moneda seleccionada no es válida.',
            'stratum_id.required' => 'El estrato es requerido.',
            'stratum_id.exists' => 'El estrato seleccionado no es válido.',
            'status_id.required' => 'El estado de gestión es requerido.',
            'status_id.exists' => 'El estado seleccionado no es válido.',
            'condition_id.required' => 'La condición es requerida.',
            'condition_id.exists' => 'La condición seleccionada no es válida.',
            'agent_id.required' => 'Debes seleccionar un agente inmobiliario.',
            'agent_id.exists' => 'El agente seleccionado no existe.',
            'referer_id.exists' => 'El referente seleccionado no existe.',
            'owner_id.exists' => 'El propietario seleccionado no existe.',
            'tenant_id.exists' => 'El arrendatario seleccionado no existe.',
            'debtor_id.exists' => 'El deudor seleccionado no existe.',
            'floors.numeric' => 'Los pisos deben ser un valor numérico.',
            'bedrooms.numeric' => 'Las habitaciones deben ser un valor numérico.',
            'bathrooms.numeric' => 'Los baños deben ser un valor numérico.',
            'garages.numeric' => 'Los garajes deben ser un valor numérico.',
            'country_code.required' => 'El país es requerido.',
            'country_code.exists' => 'El país seleccionado no es válido.',
            'state_code.required' => 'El departamento es requerido.',
            'state_code.exists' => 'El departamento seleccionado no es válido.',
            'city_code.required' => 'La ciudad es requerida.',
            'city_code.exists' => 'La ciudad seleccionada no es válida.',
            'neighborhood_code.exists' => 'El barrio seleccionado no es válido.',
            'type_complex_id.exists' => 'El tipo de complejo seleccionado no es válido.',
            'complex_code.exists' => 'El complejo seleccionado no es válido.',
            'type_direction_id.exists' => 'El tipo de dirección seleccionado no es válido.',
            'type_area_id.required' => 'La unidad / tipo de área es requerida.',
            'type_area_id.exists' => 'El tipo de área seleccionado no es válido.',
            'total_area.required' => 'El área total es requerida.',
            'total_area.numeric' => 'El área total debe ser numérica.',
            'area.numeric' => 'El área de terreno debe ser numérica.',
            'built_area.numeric' => 'El área construida debe ser numérica.',
            'antiquity.required' => 'El año de construcción es requerido.',
            'antiquity.numeric' => 'El año de construcción debe ser numérico.',
            'antiquity.min' => 'Ingresa un año de construcción válido (ej. 2015).',
            'sale_price.required' => 'El precio de venta es obligatorio para el estado de gestión seleccionado.',
            'sale_price.gt' => 'El precio de venta debe ser mayor a 0.',
            'sale_price.numeric' => 'El precio de venta debe contener solo números.',
            'rental_price.required' => 'El precio de arriendo es obligatorio para el estado de gestión seleccionado.',
            'rental_price.gt' => 'El precio de arriendo debe ser mayor a 0.',
            'rental_price.numeric' => 'El precio de arriendo debe contener solo números.',
            'administration_price.numeric' => 'El precio de administración debe contener solo números.',
            'swap_price.numeric' => 'El precio de permuta debe contener solo números.',
            'active.required' => 'Indica si el inmueble estará activo.',
            'main_photo.required' => 'La foto principal es requerida.',
            'main_photo.cmi_image' => 'La foto principal debe ser una imagen válida (jpg, png, webp, gif, heic, avif o dng).',
            'main_photo.max' => 'La foto principal no puede superar los 50 MB.',
            'photos.*.cmi_image' => 'Una de las fotos de galería no tiene un formato de imagen permitido (jpg, png, webp, heic, dng, etc.).',
            'photos.*.max' => 'Cada foto de galería no puede superar los 50 MB.',
            'main_document.mimes' => 'El documento principal debe ser pdf, doc, docx, xls, xlsx, ppt, txt, zip o rar.',
            'main_document.max' => 'El documento principal no puede superar los 50 MB.',
            'main_plan.cmi_image' => 'El plano principal debe ser una imagen válida (jpg, png, webp, dng, etc.).',
            'main_plan.max' => 'El plano principal no puede superar los 50 MB.',
            'plans.*.cmi_image' => 'Uno de los planos adicionales no tiene un formato de imagen permitido.',
            'main_audio.mimes' => 'El audio principal debe ser mp3, wav, wma, ogg o m4a.',
            'main_audio.max' => 'El audio principal no puede superar los 20 MB.',
            'main_video.mimes' => 'El video principal debe ser mp4, mov, avi, wmv, webm o mkv.',
            'main_video.max' => 'El video principal no puede superar los 50 MB.',
            'title_flag.required' => 'Indica si deseas personalizar el título.',
            'title.required_if' => 'Debes escribir el título personalizado cuando activas "Personalizar Título".',
            'title.max' => 'El título no puede superar los 255 caracteres.',
        ];
    }
}
