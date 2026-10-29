<?php
namespace App\Http\Requests\Post;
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
        $post = $this->route('post');
        return $this->user()->can('update', $post);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'title' => 'required|max:255|unique:posts,title,' . $this->route('post')->id,
            'subtitle' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255',
            'categorypost_id' => 'required', 'exists:category_posts,id',
            'attribute_posts' => 'nullable',
            'description' => 'required',
            'extract' => 'required',
            'source' => 'required',
            'published' => 'required',
            'link' => 'nullable|string',
            'author_id' => 'required', 'exists:users,id',
            'file' => 'nullable|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,html,zip,rar|max:50048',
            'files' => 'nullable',
            'image' => 'nullable|mimes:jpeg,png,jpg,gif,jfif,bmp,svg,webp,tiff,wbmp|max:20048',
            'images' => 'nullable',
            'audio' => 'nullable|mimes:mp3,wav,wave.wmv,wma,ogg|max:15048',
            'audios' => 'nullable',
            'video' => 'nullable|mimes:mp4,mpg,mpeg,wmv,mov,avi|max:50048',
            'videos' => 'nullable',
            'active' => 'required',
            'rating' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'title.nullable' => 'El título es opcional',
            'title.max' => 'Solo se permiten 255 caracteres',
            'title.string' => 'El valor no es correcto',
            'subtitle.nullable' => 'El subtítulo es opcional',
            'subtitle.max' => 'Solo se permiten 255 caracteres',
            'subtitle.string' => 'El valor no es correcto',
            'slug.nullable' => 'El prefijo es opcional',
            'slug.max' => 'Solo se permiten 255 caracteres',
            'slug.string' => 'El valor no es correcto',
            'categorypost_id.required' => 'La categoría es requerida',
            'attribute_posts.nullable' => 'Los atributos son opcionales',
            'description.required' => 'La descripción es requerida',
            'extract.required' => 'El extracto es requerido',
            'source.required' => 'La fuente es requerida',
            'published.required' => 'La fecha de publicación es requerida',
            'link.nullable' => 'El link es opcional',
            'link.string' => 'El valor no es correcto',
            'author_id.required' => 'La autoría es requerida',
            'file.nullable' => 'El documento principal es opcional',
            'file.mimes' => 'Solo estas extensiones .pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.html,.zip,.rar son permitidos',
            'file.max' => 'El tamaño máximo de la foto es de 50MB',
            'files.nullable' => 'Los documentos son opcionales',
            'image.nullable' => 'La imagen principal es opcional',
            'image.mimes' => 'Solo estas extensiones .jpeg,.png,.jpg,.gif,.jfif,.bmp,.svg,.webp,.tiff,.wbmp son permitidas',
            'image.max' => 'El tamaño máximo de la foto es de 50MB',
            'images.nullable' => 'Las imágenes son opcionales',
            'audio.nullable' => 'El audio es opcional',
            'audio.mimes' => 'Solo estas extensiones mp3,wav,wma son permitidas',
            'audios.nullable' => 'Los audios son opcionales',
            'video.nullable' => 'El video es opcional',
            'video.mimes' => 'Solo estas extensiones .mp4,.avi,.mpg,.mpeg,.mkv,.flv,.mov,.wmv,.h.264,.xvid,.rm,.webm son permitidas',
            'video.max' => 'El tamaño máximo del plano es de 50MB',
            'videos.nullable' => 'Los videos son opcionales',
            'rating.nullable' => 'La calificación es opcional',
            'active.required' => 'El activo es requerido',
        ];
    }
}
