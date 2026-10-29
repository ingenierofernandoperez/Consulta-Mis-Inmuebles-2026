<?php

namespace App\Http\Requests\SurveyQuestion;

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
        return true;
    }

    public function rules()
    {
        return [
            'survey_id' => 'required|exists:surveys,id',
            'question' => 'required|string',
            'section' => 'nullable|string',
            'type' => 'required|in:text,select,radio,checkbox,textarea',
            'options' => 'nullable|string',
            'order' => 'nullable|integer',
        ];
    }
}
