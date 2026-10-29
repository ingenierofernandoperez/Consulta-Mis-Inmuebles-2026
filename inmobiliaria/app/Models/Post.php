<?php

namespace App\Models;
use App\Models\User;
use App\Models\CategoryPost;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'posts';
    protected $primaryKey = 'id';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'title',
        'subtitle',
        'published',
        'slug',
        'categorypost_id',
        'attribute_posts',
        'description',
        'extract',
        'source',
        'link',
        'author_id',
        'file',
        'files',
        'image',
        'images',
        'video',
        'videos',
        'audio',
        'audios',
        'rating',
        'active',
    ];

    protected $dates = [
        'deleted_at',
        'published',
      ];

    protected $casts = [
        'attribute_posts' => 'array',
        'files' => 'array',
        'images' => 'array',
        'audios' => 'array',
        'videos' => 'array',
    ];

    // RELACIONES

    public function rating()
    {
      return $this->hasMany(Rating::class);
    }

    public function category_post()
    {
    	return $this->belongsTo(CategoryPost::class, 'categorypost_id', 'id');
    }

    public function attribute_posts()
    {
    	return $this->hasMany(AttributePost::class);
    }

    public function author()
    {
      return $this->belongsTo(User::class, 'author_id', 'id');
    }


    // ALMACENAMIENTO

    public function store($request)
    {
        $slug = Str::slug($request->title, '-');
        $parameters = array('[', ']','"');
        $attribute_posts = $input['attribute_posts'] = $request->input('attribute_posts');
        $attribute_posts = str_replace($attribute_posts, '', $parameters);
        $attribute_posts = serialize(sort($attribute_posts));
        $files = $input['files'] = $request->input('files');
        $files = str_replace($files, '', $parameters);
        $files = serialize(sort($files));
        $images = $input['images'] = $request->input('images');
        $images = str_replace($images, '', $parameters);
        $images = serialize(sort($images));
        $videos = $input['videos'] = $request->input('videos');
        $videos = str_replace($videos, '', $parameters);
        $videos = serialize(sort($videos));
        $audios = $input['audios'] = $request->input('audios');
        $audios = str_replace($audios, '', $parameters);
        $audios = serialize(sort($audios));
        $post = self::create($request->all() + [
            'slug' => $slug,
            'attribute_posts' => $attribute_posts,
            'files' => $files,
            'images' => $images,
            'videos' => $videos,
            'audios' => $audios,
        ]);
        return $post;
    }

    public function my_update($request)
    {
        $slug = Str::slug($request->title, '-');
        $parameters = array('[', ']','"');
        $attribute_posts = $input['attribute_posts'] = $request->input('attribute_posts');
        $attribute_posts = str_replace($attribute_posts, '', $parameters);
        $attribute_posts = serialize(sort($attribute_posts));
        $files = $input['files'] = $request->input('files');
        $files = str_replace($files, '', $parameters);
        $files = serialize(sort($files));
        $images = $input['images'] = $request->input('images');
        $images = str_replace($images, '', $parameters);
        $images = serialize(sort($images));
        $videos = $input['videos'] = $request->input('videos');
        $videos = str_replace($videos, '', $parameters);
        $videos = serialize(sort($videos));
        $audios = $input['audios'] = $request->input('audios');
        $audios = str_replace($audios, '', $parameters);
        $audios = serialize(sort($audios));
        return self::update($request->all() + [
            'slug' => $slug,
            'attribute_posts' => $attribute_posts,
            'files' => $files,
            'images' => $images,
            'videos' => $videos,
            'audios' => $audios,
        ]);
    }

    // VISIBILIDAD DE INFORMACION

    public function visible_posts()
    {
      if($this->has_role(config('app.administrador_role')))
      {
        $posts = self::withTrashed()->get();
      }elseif($this->has_role(config('app.secretario_role')))
      {
        $posts = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.agente_role'),
            config('app.cliente_role'),
            config('app.referente_role'),
            config('app.propietario_role'),
            config('app.vendedor_role'),
            config('app.comprador_role'),
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.agente_role')))
      {
         $posts = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.cliente_role'),
            config('app.referente_role'),
            config('app.propietario_role'),
            config('app.vendedor_role'),
            config('app.comprador_role'),
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.cliente_role')))
      {
         $posts = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.referente_role'),
            config('app.propietario_role'),
            config('app.vendedor_role'),
            config('app.comprador_role'),
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.referente_role')))
      {
         $posts = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.propietario_role'),
            config('app.vendedor_role'),
            config('app.comprador_role'),
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.propietario_role')))
      {
         $posts = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.vendedor_role'),
            config('app.comprador_role'),
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.vendedor_role')))
      {
         $posts = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.comprador_role'),
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.comprador_role')))
      {
         $posts = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.profesional_role')))
      {
         $posts = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.agencia_role'),
            config('app.constructora_role'),
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.agencia_role')))
      {
         $posts = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.constructora_role'),
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.constructora_role')))
      {
         $posts = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.visitante_role')))
      {
        $posts = self::where('creator_id', auth()->user()->id)->get();
      }
      return $posts;
    }

    // RECUPERACION

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function setPostAttribute($value)
    {
        $this->attributes['attribute_posts'] = json_encode($value);
    }

    // VISTAS

    public function edit_view($view = null)
    {
        $auth = Auth::user();

        if(!is_null($view) && $view == 'frontoffice')
        {
        return 'post';
        }
        else if($auth->has_any_role([
            config('app.administrador_role'),
            config('app.secretario_role'),
            config('app.agente_role'),
            config('app.referente_role'),
            config('app.cliente_role'),
            config('app.propietario_role'),
            config('app.vendedor_role'),
            config('app.comprador_role'),
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
        ]))
        {
        return 'theme.backoffice.pages.user.edit';
        }
        else
        {
        return 'theme.frontoffice.pages.user.edit';
        }
    }

    public function user_show($view = null)
    {
        $auth = Auth::user();

        if(!is_null($view) && $view == 'frontoffice')
        {
        return 'post';
        }
        else if($auth->has_any_role([
            config('app.administrador_role'),
            config('app.secretario_role'),
            config('app.agente_role'),
            config('app.referente_role'),
            config('app.cliente_role'),
            config('app.propietario_role'),
            config('app.vendedor_role'),
            config('app.comprador_role'),
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
        ]))
        {
        return 'theme.backoffice.pages.user.show';
        }
        else
        {
        return 'theme.frontoffice.pages.user.profile';
        }
    }

    // OTRAS OPERACIONES

    // LOG DE INFORMACION

    public function published()
    {
      if(!is_null($this->published))
      {
        $published = Carbon::parse($this->published)->format('d-m-Y');

        $msj = $published;
      } else
      {
        $msj = 'Indefinido';
      }
      return $msj;
    }

    public function createdData()
    {
      if(!is_null($this->created_at))
      {
        $registered = $this->created_at;
        $months = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
        $created = Carbon::parse($registered);
        $month = $months[($created->format('n')) - 1];
        $published = 'El día '.$created->format('d').' de '.$month.' de '.$created->format('Y');
        $msj = $published;
      } else
      {
        $msj = 'Indefinido';
      }
      return $msj;
    }

    public function updatedData()
    {
      if(!is_null($this->updated_at))
      {
        $edited = $this->updated_at;
        $months = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
        $updated = Carbon::parse($edited);
        $month = $months[($updated->format('n')) - 1];
        $republished = 'El día '.$updated->format('d').' de '.$month.' de '.$updated->format('Y');
        $msj = $republished;
      } else
      {
        $msj = 'Indefinido';
      }
      return $msj;
    }

    public function deletedData()
    {
      if(!is_null($this->deleted_at))
      {
        $killed = $this->deleted_at;
        $months = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
        $deleted = Carbon::parse($killed);
        $month = $months[($deleted->format('n')) - 1];
        $delpublished = 'El día '.$deleted->format('d').' de '.$month.' de '.$deleted->format('Y');
        $msj = $delpublished;
      } else
      {
        $msj = 'Indefinido';
      }
      return $msj;
    }
}
