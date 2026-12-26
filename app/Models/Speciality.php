<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Speciality extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'specialities';

    protected $primaryKey = 'id';

    protected $dates = ['deleted_at'];

    protected static bool $schemaChecked = false;

    /**
     * Asegura de manera idempotente que `description` sea LONGTEXT (evitando error 1406 Data too long)
     * y que la columna `active` exista en producción.
     */
    public static function ensureSchemaReady(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            if (!Schema::hasTable('specialities')) {
                return;
            }
            if (!Schema::hasColumn('specialities', 'active')) {
                Schema::table('specialities', function (Blueprint $table) {
                    $table->string('active', 10)->default('Si')->nullable();
                });
            }
            if (DB::getDriverName() === 'mysql') {
                $col = DB::selectOne("SHOW COLUMNS FROM `specialities` WHERE Field = 'description'");
                if ($col && isset($col->Type) && stripos((string) $col->Type, 'longtext') === false) {
                    DB::statement('ALTER TABLE `specialities` MODIFY `description` LONGTEXT NULL');
                }
            }
        } catch (\Throwable $e) {
            // No interrumpir si el usuario de BD no tiene privilegios ALTER
        }
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'name',
        'description',
        'active',
    ];

// RELACIONES

    public function users()
    {
    	return $this->belongsToMany('App\Models\User')->withTimestamps();
    }

// ALMACENAMIENTO

    public function store($request)
    {
        self::ensureSchemaReady();
        $created = self::create([
            'name' => trim((string) $request->name),
            'description' => $request->input('description'),
            'active' => $request->input('active', 'Si') ?: 'Si',
        ]);
        alert('Éxito', 'Especialidad creada con éxito', 'success');
        return $created;
    }

    public function my_update($request)
    {
        self::ensureSchemaReady();
        $this->update([
            'name' => trim((string) $request->name),
            'description' => $request->input('description'),
            'active' => $request->input('active', $this->active ?: 'Si') ?: 'Si',
        ]);
        alert('Éxito', 'Especialidad actualizada correctamente', 'success');
    }

// VALIDACION

// RECUPERACION DE INFORMACION

// OTRAS OPERACIONES

// VISTAS
    public function edit_view($view = null)
    {
        $auth = auth()->user();

        if(!is_null($view) && $view == 'frontoffice')
        {
        return 'theme.frontoffice.pages.speciality.edit';
        }
        else if($auth->has_any_role([
        config('app.administrador_role'),
        config('app.secretario_role'),
        config('app.agente_role')
        ]))
        {
        return 'theme.backoffice.pages.speciality.edit';
        }
        else
        {
        return 'theme.frontoffice.pages.speciality.edit';
        }
    }

    public function user_show($view = null)
    {
        $auth = auth()->user();

        if(!is_null($view) && $view == 'frontoffice')
        {
        return 'frontoffice.speciality.profile';
        }
        else if($auth->has_any_role([
        config('app.administrador_role'),
        config('app.secretario_role'),
        config('app.agente_role')
        ]))
        {
        return 'backoffice.speciality.show';
        }
        else
        {
        return 'frontoffice.speciality.profile';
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
