<?php

namespace App\Models;
use App\Models\User;
use App\Models\Property;
use App\Models\Product;
use App\Models\Service;
use App\Models\Message;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypePeriod extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'type_periods';

    protected $primaryKey = 'id';

    protected $fillable = [
    	'name',
        'slug',
        'number',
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

    public function users()
    {
    	return $this->belongsToMany(User::class)->withTimestamps();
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

    public function messages()
    {
    	return $this->belongsToMany(Message::class)->withTimestamps();
    }

    // ALMACENAMIENTO

    public function store($request)
    {
        $slug = Str::slug($request->name, '-');
        alert()->success('Éxito','El tipo de período se ha creado.');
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
        alert()->success('Éxito','El tipo de período se ha actualizado.');
    }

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
