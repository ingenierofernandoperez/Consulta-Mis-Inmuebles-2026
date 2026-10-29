<?php

namespace App\Models;
use App\Models\User;
use App\Models\Property;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Inspection;
use App\Models\Neighborhood;
use App\Models\TypeEntity;
use App\Models\TypeDirection;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entity extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'entities';

    protected $primaryKey = 'id';

    protected $fillable = [
    	'name',
        'nit',
        'entity_code',
        'type_entity_id',
        'country_code',
        'state_code',
        'city_code',
        'neighborhood_code',
        'type_direction_id',
        'complement',
        'numeral',
        'stripe',
        'additional',
        'address',
        'latitude',
        'longitude',
        'map_code',
        'map_link',
        'contact_id',
        'phone',
        'url',
        'zipcode',
        'email',
        'description',
        'active',
        'logo',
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
    public function type_direction()
    {
      return $this->belongsTo(TypeDirection::class, 'type_direction_id', 'id');
    }

    public function type_entity()
    {
      return $this->belongsTo(TypeEntity::class, 'type_entity_id', 'id');
    }

    public function properties()
    {
    	return $this->belongsToMany(Property::class)->withTimestamps();
    }

    public function neighborhood()
    {
      return $this->belongsTo(Neighborhood::class, 'neighborhood_code', 'neighborhood_code');
    }

    public function contact_user()
    {
      return $this->belongsTo(User::class, 'contact_id', 'id');
    }

    public function users()
    {
    	return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function country()
    {
      return $this->belongsTo(Country::class, 'country_code', 'country_code');
    }

    public function state()
    {
      return $this->belongsTo(State::class, 'state_code', 'state_code');
    }

    public function city()
    {
      return $this->belongsTo(City::class, 'city_code', 'city_code');
    }

    // ALMACENAMIENTO

    public function store($request)
    {
        $entity = self::create($request->all());
        alert('Éxito', 'Entidad creada con éxito', 'success');
        return $entity;
    }

    public function my_update($request)
    {
        self::update($request->all());
        alert('Éxito','Entidad actualizada con éxito','success');
    }

    // VISTAS

    // VALIDACION


    // RECUPERACION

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


    // OTRAS OPERACIONES
}
