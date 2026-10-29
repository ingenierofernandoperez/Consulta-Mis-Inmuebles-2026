<?php

namespace App\Models;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Inspection extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'inspections';

    protected $primaryKey = 'id';

    protected $fillable = [
        'inspection_name',
        'inspection_slug',
        'inspection_code',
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
      return $this->belongsTo(Inspection::class);
    }

    public function property()
    {
      return $this->belongsTo(Inspection::class);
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
        $this->attributes['inspection_name'] = ucfirst(ucwords($valor));
    }

    // ALMACENAMIENTO

    public function store($request)
    {
        $slug = Str::slug($request->inspection_name, '-');
        $inspection = self::create($request->all() + [
            'inspection_slug' => $slug,
        ]);
        return $inspection;
        alert('Éxito', 'Corregimiento creado con éxito', 'success');
    }

    public function my_update($request)
    {
        $slug = Str::slug($request->inspection_name, '-');
        self::update($request->all() + [
            'inspection_slug' => $slug,
        ]);
        alert('Éxito','Corregimiento actualizado','success');
    }

    // VISTAS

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
