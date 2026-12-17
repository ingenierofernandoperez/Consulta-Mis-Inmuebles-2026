<?php

namespace App\Models;
use App\Models\Permission;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'roles';

    protected $primaryKey = 'id';

    protected $fillable = [
    	'name',
        'slug',
        'description',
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

    public function permissions()
    {
    	return $this->hasMany(Permission::class);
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
        ]);
        alert('Éxito', 'El rol se ha guardado correctamente', 'success')->showConfirmButton();
        return $created;
    }

    public function my_update($request)
    {
        $rawSlug = trim((string) $request->input('slug', ''));
        $slug = Str::slug($rawSlug !== '' ? $rawSlug : (string) $request->name, '-');
        $this->update([
            'name' => trim((string) $request->name),
            'slug' => $slug,
            'description' => $request->input('description'),
        ]);
        alert('Éxito', 'El rol se ha actualizado correctamente', 'success')->showConfirmButton();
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
