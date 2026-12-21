<?php

namespace App\Http\Requests\TypeNotification;

use App\Models\TypeNotification;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() && ($this->user()->can('create', TypeNotification::class) || $this->user()->has_role(config('app.administrador_role')));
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
