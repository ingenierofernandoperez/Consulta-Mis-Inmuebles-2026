<?php

namespace App\Models;
use App\Models\User;
use App\Models\Property;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeCompany extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'type_companies';

    protected $primaryKey = 'id';

    protected $fillable = [
    	'name', 'slug',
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

    public function users()
    {
    	return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function company()
    {
    	return $this->belongsTo(Company::class, 'type_company_id', 'id');
    }

    public function properties()
    {
    	return $this->belongsToMany(Property::class)->withTimestamps();
    }

    public function products()
    {
    	return $this->belongsToMany(Product::class)->withTimestamps();
    }

    public function services()
    {
    	return $this->belongsToMany(Service::class)->withTimestamps();
    }

    // ALMACENAMIENTO

    public function store($request)
    {
        $slug = Str::slug($request->name, '-');
        alert()->success('Éxito','El tipo de compañía se ha creado.');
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
        alert()->success('Éxito','El tipo de compañía se ha actualizado.');
    }

    // VALIDACION


    // RECUPERACION DE INFORMACION


    // OTRAS OPERACIONES
}
