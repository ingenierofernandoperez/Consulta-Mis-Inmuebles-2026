<?php

namespace App\Http\Requests\Complex;

use App\Models\Complex;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    public function authorize()
    {
        $user = $this->user();
        $complex = $this->route('complex');
        if (!$user) {
            return false;
        }
        return $user->has_role(config('app.administrador_role'))
            || ($complex && $user->can('update', $complex))
            || $user->can('create', \App\Models\Property::class);
    }

    public function rules()
    {
        $complex = $this->route('complex');
        $ignoreId = is_object($complex) ? $complex->id : $complex;

        return [
            'complex_name'            => ['required', 'string', 'max:255'],
            'complex_slug'            => ['nullable', 'string', 'max:255'],
            'complex_code'            => ['nullable', 'string', 'max:100', Rule::unique('complexes', 'complex_code')->ignore($ignoreId)],
            'nit'                     => ['nullable', 'string', 'max:45'],
            'ph_regime'               => ['nullable', 'string', 'max:40'],
            'is_ph'                   => ['nullable', 'in:Si,No'],
            'type_complex_id'         => ['nullable', 'exists:type_complexes,id'],
            'country_code'            => ['required', 'string', 'max:10'],
            'state_code'              => ['required', 'string', 'max:15'],
            'city_code'               => ['required', 'string', 'max:15'],
            'neighborhood_code'       => ['nullable', 'string', 'max:100'],
            'neighborhood_name_text'  => ['nullable', 'string', 'max:150'],
            'address'                 => ['nullable', 'string', 'max:255'],
            'stratum'                 => ['nullable', 'string', 'max:25'],
            'total_units'             => ['nullable', 'integer', 'min:0', 'max:50000'],
            'towers_blocks'           => ['nullable', 'string', 'max:90'],
            'admin_fee_approx'        => ['nullable', 'numeric', 'min:0'],
            'admin_name'              => ['nullable', 'string', 'max:190'],
            'admin_type'              => ['nullable', 'string', 'max:45'],
            'admin_document'          => ['nullable', 'string', 'max:45'],
            'admin_phone'             => ['nullable', 'string', 'max:80'],
            'admin_email'             => ['nullable', 'email', 'max:160'],
            'admin_office_hours'      => ['nullable', 'string', 'max:160'],
            'admin_term_end'          => ['nullable', 'date'],
            'council_president'       => ['nullable', 'string', 'max:170'],
            'fiscal_reviewer'         => ['nullable', 'string', 'max:170'],
            'legal_personhood_number' => ['nullable', 'string', 'max:90'],
            'legal_personhood_date'   => ['nullable', 'string', 'max:50'],
            'website'                 => ['nullable', 'string', 'max:220'],
            'bank_info'               => ['nullable', 'string', 'max:255'],
            'pets_policy'             => ['nullable', 'string', 'max:45'],
            'moving_rules'            => ['nullable', 'string'],
            'source_origin'           => ['nullable', 'string', 'max:180'],
            'latitude'                => ['nullable', 'string', 'max:32'],
            'longitude'               => ['nullable', 'string', 'max:32'],
            'description'             => ['nullable', 'string'],
            'active'                  => ['nullable', 'in:Si,No'],
        ];
    }

    public function messages()
    {
        return [
            'complex_name.required' => 'El nombre de la copropiedad / conjunto es obligatorio.',
            'country_code.required' => 'Selecciona el país.',
            'state_code.required'   => 'Selecciona el departamento.',
            'city_code.required'    => 'Selecciona la ciudad o municipio.',
            'admin_email.email'     => 'El correo electrónico de administración no tiene un formato válido.',
        ];
    }
}
