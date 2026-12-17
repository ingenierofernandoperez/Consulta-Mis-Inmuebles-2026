<?php

namespace App\Models;

use App\Models\Permission as ModelsPermission;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'permissions';

    protected $primaryKey = 'id';

    protected $fillable = [
    	'name',
        'slug',
        'description',
        'role_id',
    ];

    protected $dates = [
      'deleted_at'
    ];

    public function setNameAttribute($valor)
    {
        $this->attributes['name'] = trim((string) $valor);
    }

    public function getNameAttribute($valor)
    {
        return mb_convert_case((string) $valor, MB_CASE_TITLE, 'UTF-8');
    }

    //RELACIONES

    public function role()
	{
		return $this->belongsTo(Role::class, 'role_id', 'id');
	}

    public function user()
	{
		return $this->belongsTo(User::class);
	}

	public function users()
	{
		return $this->belongsToMany(User::class)->withTimestamps();
	}

    // ALMACENAMIENTO

	public function store($request)
	{
		$rawSlug = trim((string) $request->input('slug', ''));
		$slug = Str::slug($rawSlug !== '' ? $rawSlug : (string) $request->name, '-');
		$created = self::create([
			'name' => trim((string) $request->name),
			'slug' => $slug,
			'description' => $request->input('description'),
			'role_id' => $request->input('role_id'),
		]);
		alert('Éxito', 'El permiso se ha creado correctamente', 'success')->showConfirmButton();
		return $created;
	}

	public function my_update($request)
	{
		$rawSlug = trim((string) $request->input('slug', ''));
		$slug = Str::slug($rawSlug !== '' ? $rawSlug : (string) $request->name, '-');
		$updated = $this->update([
			'name' => trim((string) $request->name),
			'slug' => $slug,
			'description' => $request->input('description'),
			'role_id' => $request->input('role_id'),
		]);
        alert('Éxito', 'El permiso se ha actualizado correctamente', 'success')->showConfirmButton();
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

    public function getCreatedDataAttribute()
    {
        if(!is_null($this->created_at))
        {
            $serializeRegistered = $this->created_at;
            $newSerializeRegistered = Carbon::parse($serializeRegistered)->format('Y-m-d H:i:s');
            $msj = $newSerializeRegistered;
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

    public function getUpdatedDataAttribute()
    {
        if(!is_null($this->updated_at))
        {
            $serializeUpdated = $this->updated_at;
            $newSerializeUpdated = Carbon::parse($serializeUpdated)->format('Y-m-d H:i:s');
            $msj = $newSerializeUpdated;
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

    public function getDeletedDataAttribute()
    {
        if(!is_null($this->deleted_at))
        {
            $serializeDeleted = $this->deleted_at;
            $newSerializeDeleted = Carbon::parse($serializeDeleted)->format('Y-m-d H:i:s');
            $msj = $newSerializeDeleted;
        } else
        {
        $msj = 'Indefinido';
        }
        return $msj;
    }


    // OTRAS OPERACIONES
}
