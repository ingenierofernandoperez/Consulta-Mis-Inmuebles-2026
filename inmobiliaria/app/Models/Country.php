<?php

namespace App\Models;
use App\Models\User;
use App\Models\State;
use App\Models\City;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Country extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'countries';

    protected $primaryKey = 'id';

    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'country_name',
        'country_slug',
        'country_code',
        'flag',
        'active',
    ];

    //RELACIONES

    public function user()
    {
      return $this->belongsTo(Country::class, 'country_id', 'country_code');
    }

    public function userdocument()
    {
      return $this->belongsTo(Country::class, 'country_document_id', 'country_code');
    }

    public function property()
    {
      return $this->belongsTo(Country::class);
    }

    public function users()
    {
      return $this->hasMany(User::class);
    }

    public function states()
    {
      return $this->hasMany(State::class);
    }

    public function cities()
    {
      return $this->hasMany(City::class);
    }

    // TRASNFORMACION

    public function setNameAttribute($valor)
    {
        $this->attributes['country_name'] = ucfirst(ucwords($valor));
    }

    public function getNameAttribute($valor)
    {
        return ucfirst(ucwords($valor));
    }

    public function setEmailAttribute($valor)
    {
        $this->attributes['country_code'] = strtoupper($valor);
    }

    // ALMACENAMIENTO

    public function store($request)
    {
        $slug = Str::slug($request->country_name, '-');
         $country = self::create($request->all() + [
            'country_slug' => $slug,
        ]);
      alert('Éxito', 'País creado con éxito', 'success');
      return $country;
    }

    public function my_update($request)
    {
        $slug = Str::slug($request->country_name, '-');
        self::update($request->all() + [
            'country_slug' => $slug,
        ]);
        alert('Éxito','País actualizado con éxito','success');
    }

    // VISTAS

    public function edit_view($view = null)
    {
        $auth = auth()->user();

        if(!is_null($view) && $view == 'frontoffice')
        {
        return 'theme.frontoffice.pages.country.edit';
        }
        else if($auth->has_any_role([
        config('app.administrador_role'),
        config('app.secretario_role'),
        config('app.agente_role')
        ]))
        {
        return 'theme.backoffice.pages.country.edit';
        }
        else
        {
        return 'theme.frontoffice.pages.country.edit';
        }
    }

    public function user_show($view = null)
    {
        $auth = auth()->user();

        if(!is_null($view) && $view == 'frontoffice')
        {
        return 'frontoffice.country.profile';
        }
        else if($auth->has_any_role([
        config('app.administrador_role'),
        config('app.secretario_role'),
        config('app.agente_role')
        ]))
        {
        return 'backoffice.country.show';
        }
        else
        {
        return 'frontoffice.country.profile';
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
