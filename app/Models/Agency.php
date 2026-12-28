<?php

namespace App\Models;
use App\Models\Country;
use App\Models\City;
use App\Models\State;
use App\Models\TypeAgency;
use App\Models\TypeDirection;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Agency extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'agencies';

    protected $primaryKey = 'id';

    protected $fillable = [
        'code',
        'name',
        'slug',
        'nit',
        'slogan',
        'ceo_id',
        'type_agency_id',
        'bank_id',
        'type_account_bank_id',
        'account_number',
        'contact_id',
        'country_id',
        'state_id',
        'city_id',
        'type_direction_id',
        'headquarters',
        'complement',
        'numeral',
        'stripe',
        'address',
        'latitude',
        'longitude',
        'map_link',
        'map_code',
        'movil',
        'phone',
        'email',
        'url',
        'zipcode',
        'description',
        'long_logo',
        'short_logo',
        'rut',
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

    public function bank()
    {
      return $this->belongsTo(Bank::class, 'bank_id', 'id');
    }
    public function type_account_bank()
    {
      return $this->belongsTo(TypeAccountBank::class, 'type_account_bank_id', 'id');
    }
    public function type_direction()
    {
      return $this->belongsTo(TypeDirection::class, 'type_direction_id', 'id');
    }

    public function ceo()
    {
      return $this->belongsTo(User::class, 'ceo_id', 'id');
    }

    public function type_agency()
    {
      return $this->belongsTo(TypeAgency::class, 'type_agency_id', 'id');
    }

    public function contact_user()
    {
      return $this->belongsTo(User::class, 'contact_id', 'id');
    }

    public function bankAccounts()
    {
        return $this->hasMany(BankAccount::class, 'agency_id', 'id');
    }

    public function defaultBankAccount()
    {
        return BankAccount::forOwner('agency', (int) $this->id, $this)->first();
    }

    // ALMACENAMIENTO

    public function buildSafeAttributes($request): array
    {
        $payload = $request->except(['_token', '_method', 'long_logo', 'short_logo', 'rut', 'bank_accounts', 'bank_accounts_default', 'bank_accounts_present']);
        $rawSlug = trim((string) ($payload['slug'] ?? ''));
        $payload['slug'] = $rawSlug !== '' ? Str::slug($rawSlug, '-') : Str::slug((string) ($payload['name'] ?? 'agencia'), '-');
        if (empty($payload['active'])) {
            $payload['active'] = 'Si';
        }
        // Filtrar contra columnas reales en BD para evitar errores por columnas opcionales
        try {
            $cols = \Illuminate\Support\Facades\Schema::getColumnListing($this->getTable());
            if (!empty($cols)) {
                $payload = array_intersect_key($payload, array_flip($cols));
            }
        } catch (\Throwable $e) {}
        return $payload;
    }

    public function store($request)
    {
        $agency = self::create($this->buildSafeAttributes($request));
        alert()->success('Éxito', 'La agencia se ha registrado correctamente.');
        return $agency;
    }

    public function my_update($request)
    {
        $this->update($this->buildSafeAttributes($request));
        alert()->success('Éxito', 'La información de la agencia se ha actualizado correctamente.');
        return $this;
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
