<?php

namespace App\Http\Requests\TypeNotification;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    public function authorize()
    {
        $typenotification = $this->route('typenotification');
        return $this->user() && ($this->user()->can('update', $typenotification) || $this->user()->has_role(config('app.administrador_role')));
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'active' => 'nullable|in:Si,No',
        ];
    }
}
