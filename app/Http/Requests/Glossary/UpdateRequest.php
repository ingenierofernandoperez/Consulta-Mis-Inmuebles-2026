<?php

namespace App\Http\Requests\Glossary;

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
        $glossary = $this->route('glossary');
        return $this->user()->can('update', $glossary);
    }

    public function rules()
    {
        return [
            'name' => 'required|string|unique:glossaries,name,' . $this->route('glossary')->id . '|max:255',
            'slug' => 'nullable|string|max:255',
            'type_glossary_id' => 'required', 'exists:type_glossaries,id',
            'font' => 'nullable|string|max:255',
            'link' => 'nullable',
            'useful.nullable' => 'nullable',
            'description' => 'required',
            'active.required' => 'required',
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'name.required' => 'El término del glosario es requerido',
            'name.string' => 'El formato no es válido',
            'name.unique' => 'El término ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres',
            'slug.nullable' => 'El simbolo es requerido',
            'slug.string' => 'El formato no es válido',
            'slug.max' => 'Solo se permite máximo 255 caracteres',
            'type_glossary_id.required' => 'El tipo de término es requerido',
            'font.nullable' => 'La fuente es opcional',
            'link.nullable' => 'El link de la fuente es opcional',
            'useful.nullable' => 'Útil del (Si, No) término es opcional',
            'description.required' => 'La descripción del término es requerido',
            'active.required' => 'El estado del término es requerido'
        ];
    }
}
