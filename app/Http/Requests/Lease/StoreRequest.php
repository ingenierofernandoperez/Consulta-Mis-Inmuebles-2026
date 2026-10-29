<?php

namespace App\Http\Requests\Lease;
use App\Models\Lease;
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
        return $this->user()->can('create', Lease::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'code_lease' => 'required|string|max:255|unique:leases,code_lease',
            'management_id' => 'required', 'exists:managements,id',
            'type_period_id' => 'required', 'exists:type_periods,id',
            'date_ini' => 'required|date',
            'date_end' => 'required|date',
            'canon' => 'required|numeric',
            'property_id' => 'required', 'exists:properties,id',
            'furnished' => 'required',
            'owners' => 'required',
            'tenants' => 'required',
            'debtors' => 'required',
            'agents' => 'required',
            'referers' => 'nullable',
            'description' => 'nullable',
            'active' => 'required',
            'creator_id' => 'required', 'exists:users,id',
        ];
    }

    public function messages()
    {
        return [
            'code_lease.required' => 'El código es requerido',
            'code_lease.unique' => 'El código ya está ocupado',
            'management_id.required' => 'La gestión es requerida',
            'management_id.exists' => 'La gestión no se encuentra registrada',
            'type_period_id.required' => 'El período es requerido',
            'type_period_id.exists' => 'El período no se encuentra registrado',
            'date_ini.required' => 'La fecha de inicio es requerida',
            'date_ini.date' => 'La fecha de inicio no tiene formato válido',
            'date_end.required' => 'La fecha de final es requerida',
            'date_end.date' => 'La fecha de final no tiene formato válido',
            'canon.required' => 'El canon es requerido',
            'canon.numeric' => 'El canon no tiene formato válido',
            'property_id.required' => 'El inmueble es requerido',
            'property_id.exists' => 'El inmueble no se encuentra registrado',
            'furnished.required' => 'El amoblado es requerido',
            'owners.required' => 'Es requerido seleccionar al menos 1 propietario(a)',
            'tenants.required' => 'Es requerido seleccionar al menos 1 arrendatario(a)',
            'debtors.required' => 'Es requerido seleccionar al menos 1 deudor(a)',
            'agents.required' => 'Es requerido seleccionar al menos 1 agente(a)',
            'referers.nullable' => 'Es opcional seleccionar al menos 1 referido(a)',
            'description.nullable' => 'La descripción es opcional',
            'active.required' => 'El activo es requerido',
            'creator_id.required' => 'La gestión es requerida',
            'creator_id.exists' => 'La gestión no se encuentra registrada',
        ];
    }
}
