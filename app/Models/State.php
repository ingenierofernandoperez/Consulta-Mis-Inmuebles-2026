<?php

namespace App\Models;
use App\Models\City;
use App\Models\Country;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class State extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'states';

    protected $primaryKey = 'id';

    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'state_name',
        'state_slug',
        'state_code',
        'country_code',
        'flag',
        'active',
    ];

    // RELACIONES

    public function user()
    {
      return $this->belongsTo(State::class, 'state_id', 'state_code');
    }

    public function userdocument()
    {
      return $this->belongsTo(State::class, 'state_document_id', 'state_code');
    }

    public function property()
    {
      return $this->belongsTo(State::class);
    }

    public function country()
    {
      return $this->belongsTo(Country::class, 'country_code', 'country_code');
    }

    public function countrydocument()
    {
      return $this->belongsTo(Country::class, 'country_document_id', 'country_code');
    }

    public function city()
    {
      return $this->belongsTo(City::class, 'city_id', 'city_code');
    }

    public function citydocument()
    {
      return $this->belongsTo(City::class, 'city_document_id', 'city_code');
    }

    public function state()
    {
      return $this->belongsTo(State::class, 'state_id', 'state_code');
    }

    public function statedocument()
    {
      return $this->belongsTo(State::class, 'state_document_id', 'state_code');
    }

    // TRASNFORMACION

    public function setNameAttribute($valor)
    {
        $this->attributes['state_name'] = ucfirst(ucwords($valor));
    }

    // ALMACENAMIENTO

    public function store($request)
    {
        $slug = Str::slug($request->state_name, '-');
        $state = self::create($request->all() + [
            'state_slug' => $slug,
        ]);
        return $state;
        alert('Éxito', 'Departamento creado con éxito', 'success');
    }

    public function my_update($request)
    {
        $slug = Str::slug($request->state_name, '-');
        self::update($request->all() + [
            'state_slug' => $slug,
        ]);
        alert('Éxito','Departamento actualizado con éxito','success');
    }

    // VISTAS

    public function edit_view($view = null)
    {
        $auth = auth()->user();

        if(!is_null($view) && $view == 'frontoffice')
        {
        return 'theme.frontoffice.pages.state.edit';
        }
        else if($auth->has_any_role([
        config('app.administrador_role'),
        config('app.secretario_role'),
        config('app.agente_role')
        ]))
        {
        return 'theme.backoffice.pages.state.edit';
        }
        else
        {
        return 'theme.frontoffice.pages.state.edit';
        }
    }

    public function user_show($view = null)
    {
        $auth = auth()->user();

        if(!is_null($view) && $view == 'frontoffice')
        {
        return 'frontoffice.state.profile';
        }
        else if($auth->has_any_role([
        config('app.administrador_role'),
        config('app.secretario_role'),
        config('app.agente_role')
        ]))
        {
        return 'backoffice.state.show';
        }
        else
        {
        return 'frontoffice.state.profile';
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
