<?php

namespace App\Models;
use App\Models\User;
use App\Models\Property;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publication extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'publications';

    protected $primaryKey = 'id';

    protected $fillable = [
    	'property_id',
        'type_publication_id',
        'websites',
        'on_real_state',
        'agents_share',
        'description',
        'active',
    ];

    protected $dates = [
      'deleted_at'
    ];

    // RELACIONES

    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id', 'id');
    }

    public function type_publication()
    {
        return $this->belongsTo(TypePublication::class, 'type_publication_id', 'id');
    }

    public function properties()
    {
    	return $this->belongsToMany(Property::class)->withTimestamps();
    }

    public static function ensureTableExists(): void
    {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('publications')) {
                \Illuminate\Support\Facades\Schema::create('publications', function (\Illuminate\Database\Schema\Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('property_id')->index();
                    $table->unsignedBigInteger('type_publication_id')->index();
                    $table->text('websites')->nullable();
                    $table->tinyInteger('on_real_state')->default(1);
                    $table->tinyInteger('agents_share')->default(1);
                    $table->text('description')->nullable();
                    $table->timestamps();
                    $table->softDeletes();
                });
            }
        } catch (\Throwable $e) {
            // Silencioso si no hay permisos DDL
        }
    }

    // ALMACENAMIENTO

    public function store($request)
    {
        $publication = self::create($request->all());
        alert()->success('Éxito','La publicación ha creado.');
        return $publication;
    }

    public function my_update($request)
    {
        self::update($request->all());
        alert()->success('Éxito','La publicación se ha actualizado.');
    }

    // VISTAS

  public function edit_view($view = null)
  {
    $auth = auth()->user();

    if(!is_null($view) && $view == 'frontoffice')
    {
      return 'theme.frontoffice.pages.publication.edit';
    }
    else if($auth->has_any_role([
      config('app.administrador_role'),
      config('app.secretario_role'),
      config('app.agente_role')
    ]))
    {
      return 'theme.backoffice.pages.publication.edit';
    }
    else
    {
      return 'theme.frontoffice.pages.publication.edit';
    }
  }

  public function user_show($view = null)
  {
    $auth = auth()->user();

    if(!is_null($view) && $view == 'frontoffice')
    {
      return 'frontoffice.publication.profile';
    }
    else if($auth->has_any_role([
      config('app.administrador_role'),
      config('app.secretario_role'),
      config('app.agente_role')
    ]))
    {
      return 'backoffice.publication.show';
    }
    else
    {
      return 'frontoffice.publication.profile';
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
