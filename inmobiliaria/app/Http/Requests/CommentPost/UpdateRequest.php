<?php

namespace App\Http\Requests\CommentPost;
use App\Models\CommentPost;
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
        $commentpost = $this->route('commentpost');
        return $this->user()->can('update', $commentpost);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|unique:comment_posts,name,' . $this->route('commentpost')->id . '|max:255',
            'image' => 'nullable|mimes:jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp',
            'description' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El nombre es requerido',
            'name.unique' => 'El nombre ya está ocupado',
            'description.nullable' => 'La descripción es opcional',
            'image.nullable' => 'La imagen es opcional',
            'image.mimes' => 'Solo estas extensiones jpeg,png,jpg,gif,bmp,svg,webp,tiff,wbmp son permitidas',
        ];
    }
}
