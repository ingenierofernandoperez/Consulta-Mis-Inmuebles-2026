<?php
namespace App\Http\Requests\TypePeriod;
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
        $typeperiod = $this->route('typeperiod');
        return $this->user()->can('update', $typeperiod);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|unique:type_periods,name,' . $this->route('typeperiod')->id . '|max:255',
            'slug' => 'nullable',
            'number' => 'required|numeric',
            'active' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'el tipo de período es requerido',
            'name.string' => 'El valor no es correcto',
            'name.unique' => 'El nombre ya está ocupado',
            'name.max' => 'Solo se permite máximo 255 caracteres',
            'slug.nullable' => 'el slug amigable es opcional',
            'slug.string' => 'El valor no es correcto',
            'slug.max' => 'Solo se permite máximo 255 caracteres',
            'number.required' => 'El número es requerido',
            'number.numeric' => 'El valor no es correcto',
            'active.required' => 'El activo si o no es requerido',
        ];
    }
}
