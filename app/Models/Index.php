<?php

namespace App\Models;

use App\Mail\MensajeParaAgente;
use App\Models\Property;
use App\Models\Service;
use App\Models\Post;
use App\Models\Agency;
use App\Models\User;
use App\Models\TypeForm;
use Auth;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\DB;

class Index extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'indexes';

    protected $primaryKey = 'id';

    protected $dates = ['deleted_at'];

    protected $casts = [
        'attachments' => 'array',
    ];

    protected $fillable = [
        'type_form_id',
        'property_id',
        'service_id',
        'agency_id',
        'agent_id',
        'ceo_id',
        'name',
        'phone',
        'email',
        'subject',
        'date',
        'time',
        'message',
        'captcha',
        'address_ip',
        'redirect',
        'active',
        'attachments',
    ];

    public function store($request)
    {
        $parameters = array('[', ']','"');
        $attachments = $input['attachments'] = $request->input('attachments');
        $attachments = str_replace($attachments, '', $parameters);
        $attachments = serialize(sort($attachments));
        $index = self::create($request->all() + [
            'attachments' => $attachments,
        ]);

      return $index;
    }

    public function my_update($request)
    {
        $parameters = array('[', ']','"');
        $attachments = $input['attachments'] = $request->input('attachments');
        $attachments = str_replace($attachments, '', $parameters);
        $attachments = serialize(sort($attachments));
        self::update($request->all() + [
            'attachments' => $attachments,
        ]);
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

    public function service()
    {
      return $this->belongsTo(Service::class, 'service_id', 'id');
    }

    public function property()
    {
      return $this->belongsTo(Property::class, 'property_id', 'id');
    }

    // RECUPERACION

    public function getRouteKeyName()
    {
        return 'slug';
    }
    public function resolveRouteBinding($value, $field = null)
    {
        if ($field) {
            return $this->where($field, $value)->firstOrFail();
        }
        if (ctype_digit((string) $value)) {
            $byId = $this->withTrashed()->where('id', (int) $value)->first();
            if ($byId) return $byId;
        }
        return $this->where('slug', $value)->firstOrFail();
    }


    public function verificarCaptcha(Request $request)
    {
        $captcha_result = Session::get('captcha_result');
        $user_input = $request->input('captcha');
        if ($captcha_result == $user_input) {
            alert('Éxito', 'Es correcto!', 'success');
            // Captcha válido, realiza la acción deseada
            // Por ejemplo, redirige al usuario a una página de éxito.
        } else {
            alert('Error', 'Incorrecto', 'warning');
            // Captcha no válido, maneja el error.
            // Puedes redirigir al usuario de vuelta al formulario con un mensaje de error.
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

    // VISTAS

    public function index($view = null)
    {
        $auth = Auth::user();

        if(!is_null($view) && $view == 'frontoffice')
        {
        return 'index';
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
        return 'theme.frontoffice.pages.index.index';
        }
    }

    public function show($request, $view = null)
    {
        $auth = Auth::user();
        if(!is_null($view) && $view == 'frontoffice')
        {
            return 'detalle-de-inmueble';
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
            return 'theme.backoffice.pages.index.show';
        }
        else
        {
            return 'theme.frontoffice.pages.detalle-de-inmueble.show';
        }
    }

    public function showagent($view = null)
    {
        $auth = Auth::user();

        if(!is_null($view) && $view == 'frontoffice')
        {
        return 'detalle-de-agente';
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
        return 'theme.backoffice.pages.property.show';
        }
        else
        {
        return 'theme.frontoffice.pages.detalle-de-agente.show';
        }
    }

    public function featured($view = null)
    {
        $auth = Auth::user();

        if(!is_null($view) && $view == 'frontoffice')
        {
        return 'inmuebles/destacados/';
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
        return 'theme.backoffice.pages.property.index';
        }
        else
        {
        return 'theme.frontoffice.pages.inmuebles.destacados.index';
        }
    }

    public function aboutus($view = null)
    {
        $auth = Auth::user();

        if(!is_null($view) && $view == 'frontoffice')
        {
        return 'nosotros';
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
        return 'theme.backoffice.pages.agency.index';
        }
        else
        {
        return 'theme.frontoffice.pages.nosotros.index';
        }
    }

    public function blog($view = null)
    {
        $auth = Auth::user();

        if(!is_null($view) && $view == 'frontoffice')
        {
        return 'blog';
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
        return 'theme.backoffice.pages.agency.index';
        }
        else
        {
        return 'theme.frontoffice.pages.blog.index';
        }
    }

    public function services($view = null)
    {
        $auth = Auth::user();

        if(!is_null($view) && $view == 'frontoffice')
        {
        return 'servicios';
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
        return 'theme.backoffice.pages.agency.index';
        }
        else
        {
        return 'theme.frontoffice.pages.servicios.index';
        }
    }

    public function faq($view = null)
    {
        $auth = Auth::user();

        if(!is_null($view) && $view == 'frontoffice')
        {
        return 'preguntas-frecuentes';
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
        return 'theme.backoffice.pages.agency.index';
        }
        else
        {
        return 'theme.frontoffice.pages.preguntas-frecuentes.index';
        }
    }

    public function glossary($view = null)
    {
        $auth = Auth::user();

        if($view == null || $view == 'frontoffice')
        {
        return 'glosario';
        }
        else if($auth->has_any_role([
            config('app.administrador_role'),
            config('app.secretario_role'),
            config('app.agente_role'),
            config('app.referente_role'),
            config('app.cliente_role'),
            config('app.propietario_role'),
            config('app.arrendatario_role'),
            config('app.deudor_role'),
            config('app.vendedor_role'),
            config('app.comprador_role'),
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
        ]))
        {
        return 'theme.backoffice.pages.glossary.index';
        }
        else
        {
        return 'theme.frontoffice.pages.glosario.index';
        }
    }

    public function contactus($view = null)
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
        return 'theme.backoffice.pages.agency.index';
        }
        else
        {
        return 'theme.frontoffice.pages.contactanos.index';
        }
    }

    public function edit_view($view = null)
    {
        $auth = Auth::user();

        if(!is_null($view) && $view == 'frontoffice')
        {
        return 'index';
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
        return 'property';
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
        return 'theme.frontoffice.pages.user.profile';
        }
    }
}
