<?php

namespace App\Http\Requests\Publication;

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
        $publication = $this->route('publication');
        return $this->user()->can('update', $publication);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'property_id' => 'required|integer|exists:properties,id',
            'type_publication_id' => 'required|integer|exists:type_publications,id',
            'websites' => 'nullable|string',
            'on_real_state' => 'nullable|in:0,1',
            'agents_share' => 'nullable|in:0,1',
            'description' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'property_id.required' => 'Debes seleccionar un inmueble.',
            'type_publication_id.required' => 'Debes seleccionar un tipo de publicación.',
        ];
    }
}
