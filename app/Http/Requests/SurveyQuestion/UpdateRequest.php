<?php

namespace App\Http\Requests\SurveyQuestion;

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

    public function rules()
    {
        return [
            'question' => 'required|string',
            'section' => 'nullable|string',
            'type' => 'required|in:text,select,radio,checkbox,textarea',
            'options' => 'nullable|string',
            'order' => 'nullable|integer',
        ];
    }
}
