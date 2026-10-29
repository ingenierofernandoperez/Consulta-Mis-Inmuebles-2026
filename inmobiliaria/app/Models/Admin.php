<?php

namespace App\Models;
use App\Models\User;
use App\Models\Role;
use Auth;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory, SoftDeletes;

    // VALIDACION

    // RECUPERACION

    // VISTAS
    public function edit_view($view = null)
    {
        $auth = Auth::user();

        if(!is_null($view) && $view == 'frontoffice')
        {
        return 'theme.frontoffice.pages.user.edit';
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
        return 'theme.backoffice.pages.user.edit';
        }
        else
        {
        return 'theme.frontoffice.pages.user.edit';
        }
    }

    public function user_show($view = null)
    {
        $auth = Auth::user();

        if(!is_null($view) && $view == 'frontoffice')
        {
        return 'theme.frontoffice.pages.usuario.perfil';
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
        return 'theme.backoffice.pages.user.show';
        }
        else
        {
        return 'theme.frontoffice.pages.usuario.perfil';
        }
    }

    // VISIBILIDAD DE INFORMACION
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
                config('app.referente_role'),
                config('app.cliente_role'),
                config('app.propietario_role'),
                config('app.vendedor_role'),
                config('app.comprador_role'),
                config('app.profesional_role')
            ]);
            })->get();
        }elseif($this->has_role(config('app.agente_role')))
        {
            $users = self::whereHas('roles', function($q){
            $q->whereIn('slug', [
                config('app.referente_role'),
                config('app.cliente_role'),
                config('app.propietario_role'),
                config('app.vendedor_role'),
                config('app.comprador_role'),
                config('app.profesional_role')
            ]);
            })->get();
        }elseif($this->has_role(config('app.referente_role')))
        {
            $users = self::whereHas('roles', function($q){
            $q->whereIn('slug', [
                config('app.vendedor_role'),
                config('app.comprador_role')
            ]);
            })->get();
        }elseif($this->has_role(config('app.cliente_role')))
        {
        $users = self::whereHas('roles', function($q){
            $q->whereIn('slug', [
                config('app.propietario_role'),
                config('app.vendedor_role'),
                config('app.comprador_role'),
                config('app.profesional_role')
            ]);
        })->get();
        }elseif($this->has_role(config('app.propietario_role')))
        {
        $users = self::whereHas('roles', function($q){
            $q->whereIn('slug', [
                config('app.vendedor_role'),
                config('app.comprador_role'),
                config('app.profesional_role')
            ]);
        })->get();
        }elseif($this->has_role(config('app.vendedor_role')))
        {
            $users = self::where('id', auth()->user()->id)->get();
        }elseif($this->has_role(config('app.comprador_role')))
        {
        $users = self::where('id', auth()->user()->id)->get();
        }elseif($this->has_role(config('app.profesional_role')))
        {
        $users = self::where('id', auth()->user()->id)->get();
        }
        return $users;
    }

    public function visible_roles()
    {
        if($this->has_role(config('app.administrador_role'))) {
            $roles = Role::all();
        }elseif($this->has_role(config('app.secretario_role'))) {
            $roles = Role::whereIn('slug', [
                config('app.agente_role'),
                config('app.referente_role'),
                config('app.cliente_role'),
                config('app.propietario_role'),
                config('app.vendedor_role'),
                config('app.comprador_role'),
                config('app.profesional_role')
                ]
                )->get();
        }elseif($this->has_role(config('app.agente_role'))) {
            $roles = Role::whereIn('slug', [
                config('app.referente_role'),
                config('app.cliente_role'),
                config('app.propietario_role'),
                config('app.vendedor_role'),
                config('app.comprador_role'),
                config('app.profesional_role')
                ]
                )->get();
        }elseif($this->has_role(config('app.referente_role'))) {
            $roles = Role::whereIn('slug', [
                config('app.cliente_role'),
                config('app.propietario_role'),
                config('app.vendedor_role'),
                config('app.comprador_role'),
                config('app.profesional_role')
                ]
                )->get();
        }elseif($this->has_role(config('app.cliente_role'))) {
            $roles = Role::whereIn('slug', [
                config('app.propietario_role'),
                config('app.vendedor_role'),
                config('app.comprador_role'),
                config('app.profesional_role')
                ]
                )->get();
        }elseif($this->has_role(config('app.propietario_role'))) {
            $roles = Role::whereIn('slug', [
                config('app.vendedor_role'),
                config('app.comprador_role'),
                config('app.profesional_role')
                ]
                )->get();
        }elseif($this->has_role(config('app.vendedor_role'))) {
            $roles = Role::where('id', auth()->user()->id)->get();
        }elseif($this->has_role(config('app.comprador_role'))) {
            $roles = Role::where('id', auth()->user()->id)->get();
        }elseif($this->has_role(config('app.profesional_role'))) {
            $roles = Role::where('id', auth()->user()->id)->get();
        }
        return $roles;
    }

    public function show($view = null)
    {
        $auth = Auth::user();
        if(!is_null($view) && $view == 'frontoffice')
        {
            return 'administracion';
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
            return 'theme.backoffice.pages.administracion.show';
        }
        else
        {
            return url('/');
        }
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
