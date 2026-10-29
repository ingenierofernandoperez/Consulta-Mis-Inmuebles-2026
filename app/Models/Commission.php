<?php

namespace App\Models;
use App\Models\User;
use App\Models\Property;
use App\Models\Consultancy;
use App\Models\Product;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commission extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'commissions';

    protected $primaryKey = 'id';

    protected $fillable = [
    	'user_id',
        'date',
        'type_concept',
        'concept_id',
        'property_id',
        'consultancy_id',
        'product_id',
        'service_id',
        'amount',
        'approved',
        'paid',
        'title',
        'description',
        'active',
    ];

    protected $dates = [
      'deleted_at'
    ];

    public function setNameAttribute($valor)
    {
        $this->attributes['title'] = ucfirst($valor);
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

    public function consultancies()
    {
    	return $this->belongsToMany(Consultancy::class)->withTimestamps();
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
      $commission = self::create($request->all());
      alert('Éxito', 'La comisión se ha creado con éxito', 'success');
      return $commission;
    }

    public function my_update($request)
    {
      self::update($request->all());
      alert('Éxito','La comisión se ha actualizado','success');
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
