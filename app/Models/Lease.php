<?php

namespace App\Models;
use App\Models\Management;
use App\Models\User;
use App\Models\Period;
use App\Models\Property;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lease extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'leases';

    protected $primaryKey = 'id';

    protected $fillable = [
    	'code_lease',
        'management_id',
        'type_period_id',
        'date_ini',
        'date_end',
        'canon',
        'property_id',
        'furnished',
        'owners',
        'tenants',
        'debtors',
        'agents',
        'referers',
        'description',
        'active',
        'creator_id',
    ];

    protected $casts = [
        'owners' => 'array',
        'tenants' => 'array',
        'debtors' => 'array',
        'agents' => 'array',
        'referers' => 'array',
    ];

    protected $dates = [
        'deleted_at',
        'date_ini',
        'date_end',
    ];

    public function setCodeLeaseAttribute($valor)
    {
        $this->attributes['code_lease'] = strtoupper($valor);
    }

    public function getCodeLeaseAttribute($valor)
    {
        return strtoupper($valor);
    }

    // RELACIONES

    public function management()
    {
      return $this->belongsTo(Management::class, 'management_id', 'id');
    }

    public function type_period()
    {
      return $this->belongsTo(TypePeriod::class, 'type_period_id', 'id');
    }

    public function properties()
    {
    	return $this->belongsToMany(Property::class)->withTimestamps();
    }

    public function owners()
    {
    	return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function tenants()
    {
    	return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function debtors()
    {
    	return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function agents()
    {
    	return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function referers()
    {
    	return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function creator()
    {
    	return $this->belongsTo(User::class, 'creator_id', 'id');
    }

    // ALMACENAMIENTO

    public function store($request)
    {
        alert()->success('Éxito','El arrendamiento se ha creado.');
        $parameters = array('[', ']','"');
        $owners = $input['owners'] = $request->input('owners');
        $owners = str_replace($owners, '', $parameters);
        $owners = serialize(sort($owners));
        $tenants = $input['tenants'] = $request->input('tenants');
        $tenants = str_replace($tenants, '', $parameters);
        $tenants = serialize(sort($tenants));
        $debtors = $input['debtors'] = $request->input('debtors');
        $debtors = str_replace($debtors, '', $parameters);
        $debtors = serialize(sort($debtors));
        $agents = $input['agents'] = $request->input('agents');
        $agents = str_replace($agents, '', $parameters);
        $agents = serialize(sort($agents));
        $referers = $input['referers'] = $request->input('referers');
        $referers = str_replace($referers, '', $parameters);
        $referers = serialize(sort($referers));
        return self::create($request->all() + [
            'owners' => $owners,
            'tenants' => $tenants,
            'debtors' => $debtors,
            'agents' => $agents,
            'referers' => $referers,
        ]);
    }

    public function my_update($request)
    {
        $parameters = array('[', ']','"');
        $owners = $input['owners'] = $request->input('owners');
        $owners = str_replace($owners, '', $parameters);
        $owners = serialize(sort($owners));
        $tenants = $input['tenants'] = $request->input('tenants');
        $tenants = str_replace($tenants, '', $parameters);
        $tenants = serialize(sort($tenants));
        $debtors = $input['debtors'] = $request->input('debtors');
        $debtors = str_replace($debtors, '', $parameters);
        $debtors = serialize(sort($debtors));
        $agents = $input['agents'] = $request->input('agents');
        $agents = str_replace($agents, '', $parameters);
        $agents = serialize(sort($agents));
        $referers = $input['referers'] = $request->input('referers');
        $referers = str_replace($referers, '', $parameters);
        $referers = serialize(sort($referers));
        self::update($request->all() + [
            'owners' => $owners,
            'tenants' => $tenants,
            'debtors' => $debtors,
            'agents' => $agents,
            'referers' => $referers,
        ]);
        alert()->success('Éxito','El arrendamiento se ha actualizado.');
    }

    // VALIDACION


    // RECUPERACION

    public function dateIniData()
    {
      if(!is_null($this->date_ini))
      {
        $registered = $this->date_ini;
        $months = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
        $dateIni = Carbon::parse($registered);
        $month = $months[($dateIni->format('n')) - 1];
        $published = 'El día '.$dateIni->format('d').' de '.$month.' de '.$dateIni->format('Y');
        $msj = $published;
      } else
      {
        $msj = 'Indefinido';
      }
      return $msj;
    }

    public function dateEndData()
    {
      if(!is_null($this->date_end))
      {
        $registered = $this->date_end;
        $months = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
        $dateEnd = Carbon::parse($registered);
        $month = $months[($dateEnd->format('n')) - 1];
        $published = 'El día '.$dateEnd->format('d').' de '.$month.' de '.$dateEnd->format('Y');
        $msj = $published;
      } else
      {
        $msj = 'Indefinido';
      }
      return $msj;
    }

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
