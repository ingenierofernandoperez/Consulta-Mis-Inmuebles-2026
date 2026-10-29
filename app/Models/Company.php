<?php

namespace App\Models;
use App\Models\Country;
use App\Models\City;
use App\Models\State;
use App\Models\TypeCompany;
use App\Models\TypeDirection;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'companies';

    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'slug',
        'nit',
        'slogan',
        'type_company_id',
        'contact_id',
        'country_id',
        'state_id',
        'city_id',
        'type_direction_id',
        'complement',
        'numeral',
        'stripe',
        'address',
        'latitude',
        'longitude',
        'map_link',
        'map_code',
        'phone',
        'email',
        'url',
        'zipcode',
        'description',
        'long_logo',
        'short_logo',
        'rut',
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

    public function country()
    {
      return $this->belongsTo(Country::class, 'country_id', 'country_code');
    }

    public function state()
    {
      return $this->belongsTo(State::class, 'state_id', 'state_code');
    }

    public function city()
    {
      return $this->belongsTo(City::class, 'city_id', 'city_code');
    }

    public function type_direction()
    {
      return $this->belongsTo(TypeDirection::class, 'type_direction_id', 'id');
    }

    public function type_company()
    {
      return $this->belongsTo(TypeCompany::class, 'type_company_id', 'id');
    }

    public function contact_user()
    {
      return $this->belongsTo(User::class, 'contact_id', 'id');
    }

    // ALMACENAMIENTO

    public function store($request)
    {
        $slug = Str::slug($request->name, '-');
        alert()->success('Éxito','La compañía se ha creado.');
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
        alert()->success('Éxito','La compañía se ha actualizado.');
    }

    // VISTAS
}
