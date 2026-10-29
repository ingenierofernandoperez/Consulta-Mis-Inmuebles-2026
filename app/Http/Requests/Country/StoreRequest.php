<?php

namespace App\Http\Requests\Country;
use App\Models\Country;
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
        return $this->user()->can('create',Country::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'country_name' => 'required|max:100',
            'country_code' => 'required|max:3',
            'flag' => 'nullable|mimes:jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp',
        ];
    }

    public function messages()
    {
        return [
            'country_name.required' => 'El país es requerido',
            'country_name.max' => 'Solo se permiten 100 caracteres',
            'country_code.required' => 'El código de país es requerido',
            'country_code.max' => 'Solo se permiten 3 caracteres',
            'flag.nullable' => 'La bandera es opcional',
            'flag.mimes' => 'Solo estas extensiones jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp son permitidas',
        ];
    }
}
