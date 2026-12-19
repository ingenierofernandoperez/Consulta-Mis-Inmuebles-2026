<?php

namespace App\Models;
use App\Models\User;
use App\Models\Property;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'status';

    protected $primaryKey = 'id';

    protected $fillable = [
    	'name',
        'slug',
        'watermark',
        'description',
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

    /**
     * Clasifica semánticamente un estado de gestión en:
     * 'both' (Vendo y Arriendo), 'rental' (Solo Arriendo), 'sale' (Solo Venta),
     * 'swap' (Permuta) u 'other' (Vendido, Arrendado, Reservado, etc.).
     */
    public static function classifyName(?string $name, ?int $id = null): string
    {
        $raw = mb_strtolower(trim((string) $name), 'UTF-8');
        $norm = strtr($raw, [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'ä' => 'a', 'ë' => 'e', 'ï' => 'i', 'ö' => 'o', 'ü' => 'u', 'ñ' => 'n',
        ]);

        // Estados cerrados / inactivos (pasado participio) no cuentan como operación activa
        if ($norm !== '' && preg_match('/\b(vendid[oa]s?|arrendad[oa]s?|alquilad[oa]s?|permutad[oa]s?|reservad[oa]s?|retirad[oa]s?|suspendid[oa]s?|cancelad[oa]s?|inactiv[oa]s?)\b/i', $norm)) {
            return 'other';
        }

        $hasSale = $norm !== '' && (bool) preg_match('/\b(vend\w*|vent\w*|compr\w*)\b/i', $norm);
        $hasRent = $norm !== '' && (bool) preg_match('/\b(arriend\w*|arrend\w*|alquil\w*|rent\w*)\b/i', $norm);
        $hasSwap = $norm !== '' && (bool) preg_match('/\b(permut\w*)\b/i', $norm);

        if ($hasSale && $hasRent) {
            return 'both';
        }
        if ($hasRent || ($id === 1 && !$hasSale && !$hasSwap)) {
            return 'rental';
        }
        if ($hasSale || ($id === 2 && !$hasRent && !$hasSwap)) {
            return 'sale';
        }
        if ($hasSwap) {
            return 'swap';
        }
        return 'other';
    }

    public static function classifyById($id): string
    {
        if (!is_numeric($id) || (int) $id <= 0) {
            return 'other';
        }
        $intId = (int) $id;
        $map = Property::statusModesMap();
        if (isset($map[$intId])) {
            return $map[$intId];
        }
        $row = self::withTrashed()->find($intId);
        if ($row) {
            Property::clearStatusModesCache();
            return self::classifyName($row->name, $intId);
        }
        return $intId === 1 ? 'rental' : ($intId === 2 ? 'sale' : 'other');
    }

    public function operationMode(): string
    {
        return self::classifyName($this->name, (int) $this->id);
    }

    // RELACIONES

    public function properties()
    {
    	return $this->belongsToMany(Property::class)->withTimestamps();
    }

    // ALMACENAMIENTO

    public function store($request)
    {
        $slug = Str::slug($request->name, '-');
        Property::clearStatusModesCache();
        alert()->success('Éxito','El estado se ha creado.');
        return self::create($request->all() + [
            'slug' => $slug,
        ]);

    }

    public function my_update($request)
    {
        $slug = Str::slug($request->name, '-');
        Property::clearStatusModesCache();
        $updated = self::update($request->all() + [
            'slug' => $slug,
        ]);
        alert()->success('Éxito','El estado se ha actualizado.');
        return $updated;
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
