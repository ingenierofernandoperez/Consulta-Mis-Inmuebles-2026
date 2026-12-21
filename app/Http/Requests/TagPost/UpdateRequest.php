<?php

namespace App\Http\Requests\TagPost;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    public function authorize()
    {
        return (bool) $this->user();
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'active' => 'nullable|in:Si,No',
        ];
    }
}
