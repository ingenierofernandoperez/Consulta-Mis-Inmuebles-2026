<?php

namespace App\Http\Requests\Faq;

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
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'question' => 'required|string|max:255|unique:faqs,question,' . $this->route('faq')->id,
            'answer' => 'required',
            'active' => 'required|in:Si,No',
            'order_by' => 'nullable|integer',
        ];
    }

    public function messages()
    {
        return [
            'question.required' => 'La pregunta es requerida',
            'question.string' => 'El formato no es válido',
            'question.unique' => 'La pregunta ya existe',
            'question.max' => 'Solo se permite máximo 255 caracteres',
            'answer.required' => 'La respuesta es requerida',
            'active.required' => 'El estado es requerido',
            'active.in' => 'El estado debe ser Si o No',
            'order_by.integer' => 'El orden debe ser un número entero',
        ];
    }
}
