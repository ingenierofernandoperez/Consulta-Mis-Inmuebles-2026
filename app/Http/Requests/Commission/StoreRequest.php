<?php

namespace App\Http\Requests\Commission;
use App\Models\Commission;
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
        return $this->user()->can('create', Commission::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'date' => 'required|date',
            'user_id' => 'required', 'exists:users,id',
            'type_concept' => 'required',
            'concept_id' => 'required', 'exists:concepts,id',
            'property_id' => 'nullable', 'exists:properties,id',
            'consultancy_id' => 'nullable', 'exists:consultancies,id',
            'product_id' => 'nullable', 'exists:products,id',
            'service_id' => 'nullable', 'exists:services,id',
            'amount' => 'required|string|max:255',
            'approved' => 'required',
            'paid' => 'required',
            'title' => 'required|string|max:255',
            'description' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'La comisión es requerida',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres',
            'symbol.required' => 'El symbolo es requerido',
            'symbol.unique' => 'El nombre ya está ocupado',
            'symbol.max' => 'Solo se permite máximo 3 caracteres'
        ];
    }
}
