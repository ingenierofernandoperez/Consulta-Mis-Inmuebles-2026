<?php

namespace App\Models;
use App\Models\User;
use App\Models\Post;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttributePost extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'attribute_posts';

    protected $primaryKey = 'id';

    protected $fillable = [
    	'name',
        'slug',
        'characteristic',
        'active',
    ];

    protected $dates = [
      'deleted_at'
    ];

    public function setNameAttribute($valor)
    {
        $this->attributes['name'] = ucfirst($valor);
    }

    public function getNameAttribute($valor)
    {
        return ucfirst($valor);
    }

    // RELACIONES

    public function posts()
    {
    	return $this->belongsToMany(Post::class)->withTimestamps();
    }

    // ALMACENAMIENTO

    public function store($request)
    {
        $slug = Str::slug($request->name, '-');
        alert()->success('Éxito','El atributo de entrada se ha creado.');
        return self::create($request->all() + [
            'slug' => $slug,
        ]);
    }

    public function my_update($request)
    {
        $slug = Str::slug($request->name, '-');
        self::update($request->all() + [
            'slug' => $slug,
        ]);
        alert()->success('Éxito','El atributo de entrada se ha actualizado.');
    }

    // VALIDACION


    // RECUPERACION DE INFORMACION


    // OTRAS OPERACIONES
}
