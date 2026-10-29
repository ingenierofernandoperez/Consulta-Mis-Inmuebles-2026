<?php
namespace App\Models;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class Contact extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'contacts';

    protected $primaryKey = 'id';

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'type_form_id',
        'property_id',
        'agency_id',
        'agent_id',
        'ceo_id',
        'name',
        'phone',
        'email',
        'subject',
        'message',
        'address_ip',
        'redirect',
        'accepted',
        'active',
    ];

    public function setNameAttribute($valor)
    {
        $this->attributes['name'] = strtolower($valor);
    }

    public function getNameAttribute($valor)
    {
        return ucwords($valor);
    }

    // ALMACENAMIENTO

    public function store($request)
    {
      $contact = self::create($request->all());
      return $contact;
    }

    public function my_update($request)
    {
      self::update($request->all());
    }

    // RELACIONES

    public function type_form()
    {
    	return $this->belongsTo(TypeForm::class, 'type_form_id', 'id');
    }

    public function agent()
    {
      return $this->belongsTo(User::class, 'agent_id', 'id');
    }

    public function ceo()
    {
      return $this->belongsTo(User::class, 'ceo_id', 'id');
    }

    public function agency()
    {
      return $this->belongsTo(Agency::class, 'agency_id', 'id');
    }

    public function property()
    {
      return $this->belongsTo(Property::class, 'property_id', 'id');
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

    // VISTAS
/*
    public function index($view = null)
    {
        $auth = Auth::user();

        if(!is_null($view) && $view == 'frontoffice')
        {
        return 'contactanos';
        }
        else if($auth->has_any_role([
            config('app.administrador_role'),
            config('app.secretario_role'),
            config('app.agente_role'),
            config('app.referente_role'),
            config('app.cliente_role'),
            config('app.propietario_role'),
            config('app.vendedor_role'),
            config('app.comprador_role'),
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
        ]))
        {
        return 'theme.backoffice.pages.contact.index';
        }
        else
        {
        return 'theme.frontoffice.pages.contactanos.index';
        }
    }
*/
/*
    public function contactanos($view = null)
    {
        $auth = Auth::user();

        if(!is_null($view) && $view == 'frontoffice')
        {
        return 'contactanos';
        }
        else if($auth->has_any_role([
            config('app.administrador_role'),
            config('app.secretario_role'),
            config('app.agente_role'),
            config('app.referente_role'),
            config('app.cliente_role'),
            config('app.propietario_role'),
            config('app.vendedor_role'),
            config('app.comprador_role'),
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
        ]))
        {
        return 'theme.backoffice.pages.contact.index';
        }
        else
        {
        return 'theme.frontoffice.pages.contactanos.index';
        }
    }
*/
/*
    public function show($view = null)
    {
        $auth = Auth::user();
        if(!is_null($view) && $view == 'frontoffice')
        {
            return 'contactanos';
        }
        else if($auth->has_any_role([
            config('app.administrador_role'),
            config('app.secretario_role'),
            config('app.agente_role'),
            config('app.referente_role'),
            config('app.cliente_role'),
            config('app.propietario_role'),
            config('app.vendedor_role'),
            config('app.comprador_role'),
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
        ]))
        {
            return 'theme.backoffice.pages.contact.show';
        }
        else
        {
            return 'theme.frontoffice.pages.contactanos.show';
        }
    }
*/
    // VISIBILIDAD DE LA INFORMACION POR ROLES

    public function visible_users()
    {
      if($this->has_role(config('app.administrador_role')))
      {
        $users = self::withTrashed()->get();
      }elseif($this->has_role(config('app.secretario_role')))
      {
        $users = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.agente_role'),
            config('app.cliente_role'),
            config('app.referente_role'),
            config('app.propietario_role'),
            config('app.vendedor_role'),
            config('app.comprador_role'),
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.agente_role')))
      {
         $users = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.cliente_role'),
            config('app.referente_role'),
            config('app.propietario_role'),
            config('app.vendedor_role'),
            config('app.comprador_role'),
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.cliente_role')))
      {
         $users = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.referente_role'),
            config('app.propietario_role'),
            config('app.vendedor_role'),
            config('app.comprador_role'),
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.referente_role')))
      {
         $users = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.propietario_role'),
            config('app.vendedor_role'),
            config('app.comprador_role'),
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.propietario_role')))
      {
         $users = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.vendedor_role'),
            config('app.comprador_role'),
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.vendedor_role')))
      {
         $users = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.comprador_role'),
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.comprador_role')))
      {
         $users = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.profesional_role')))
      {
         $users = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.agencia_role'),
            config('app.constructora_role'),
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.agencia_role')))
      {
         $users = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.constructora_role'),
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.constructora_role')))
      {
         $users = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.visitante_role')))
      {
        $users = self::where('id', auth()->user()->id)->get();
      }
      return $users;
    }
/*
    public function visible_roles()
    {
        if($this->has_role(config('app.administrador_role'))) $roles = Role::all();
        if($this->has_any_role([
            config('app.secretario_role'),
            config('app.agente_role'),
            config('app.referente_role'),
            config('app.propietario_role'),
            config('app.vendedor_role'),
            config('app.comprador_role'),
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
            config('app.visitante_role'),
        ]))
        {
        $roles = Role::where('slug', config('app.cliente_role'))->get();
        }
        return $roles;
    }
*/
}
