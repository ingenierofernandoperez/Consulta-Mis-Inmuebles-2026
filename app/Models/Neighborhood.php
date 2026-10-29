<?php

namespace App\Models;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Inspection;
use App\Models\Property;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Neighborhood extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'neighborhoods';

    protected $primaryKey = 'id';

    protected $fillable = [
        'neighborhood_name',
        'neighborhood_slug',
        'neighborhood_code',
        'city_code',
        'state_code',
        'country_code',
        'active',
    ];

    protected $dates = [
      'deleted_at'
    ];

    // RELACIONES

    public function user()
    {
      return $this->belongsTo(Property::class);
    }

    public function property()
    {
      return $this->belongsTo(Neighborhood::class);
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

    // TRASNFORMACION

    public function setNameAttribute($valor)
    {
        $this->attributes['neighborhood_name'] = ucfirst(ucwords($valor));
    }

    // ALMACENAMIENTO

    public function store($request)
    {
        $slug = Str::slug($request->neighborhood_name, '-');
        $neighborhood = self::create($request->all() + [
            'neighborhood_slug' => $slug,
        ]);
        return $neighborhood;
        alert('Éxito', 'Barrio creado con éxito', 'success');
    }

    public function my_update($request)
    {
        $slug = Str::slug($request->neighborhood_name, '-');
        self::update($request->all() + [
            'neighborhood_slug' => $slug,
        ]);
        alert('Éxito','Barrio actualizado','success');
    }

    // VISTAS

    public function edit_view($view = null)
    {
        $auth = auth()->user();

        if(!is_null($view) && $view == 'frontoffice')
        {
        return 'theme.frontoffice.pages.neighborhood.edit';
        }
        else if($auth->has_any_role([
        config('app.administrador_role'),
        config('app.secretario_role'),
        config('app.agente_role')
        ]))
        {
        return 'theme.backoffice.pages.neighborhood.edit';
        }
        else
        {
        return 'theme.frontoffice.pages.neighborhood.edit';
        }
    }

    public function user_show($view = null)
    {
        $auth = auth()->user();

        if(!is_null($view) && $view == 'frontoffice')
        {
        return 'frontoffice.neighborhood.profile';
        }
        else if($auth->has_any_role([
        config('app.administrador_role'),
        config('app.secretario_role'),
        config('app.agente_role')
        ]))
        {
        return 'backoffice.neighborhood.show';
        }
        else
        {
        return 'frontoffice.neighborhood.profile';
        }
    }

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
}
