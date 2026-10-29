<?php

namespace App\Models;
use App\Events\PropertyPublished;
use App\Models\User;
use App\Models\Category;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Inspection;
use App\Models\Index;
use App\Models\Neighborhood;
use App\Models\TypeComplex;
use App\Models\Complex;
use App\Models\InternalAttribute;
use App\Models\ExternalAttribute;
use App\Models\IndustryAttribute;
use Auth;
use Carbon\Carbon;
use Illuminate\Support\Str;
use willvincent\Rateable\Rateable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Conner\Likeable\Likeable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use willvincent\Rateable\Rating;

class Property extends Model
{
    use HasFactory, SoftDeletes, Rateable;

    protected $table = 'properties';

    protected $primaryKey = 'id';

    protected $fillable = [
      'code',
      'enrollment',
      'slug',
      'exclusive',
      'featured',
      'furnished',
      'negotiable',
      'discounted',
      'category_id',
      'zone_id',
      'currency_id',
      'floors',
      'stratum_id',
      'status_id',
      'condition_id',
      'agent_id',
      'referer_id',
      'owner_id',
      'tenant_id',
      'debtor_id',
      'bedrooms',
      'bathrooms',
      'garages',
      'country_code',
      'state_code',
      'city_code',
      'neighborhood_code',
      'type_complex_id',
      'complex_code',
      'type_direction_id',
      'complement',
      'numeral',
      'stripe',
      'additional',
      'address',
      'zipcode',
      'sale_price',
      'sale_price_old',
      'sale_price_range',
      'rental_price',
      'rental_price_old',
      'rental_price_range',
      'administration_price',
      'swap_price',
      'latitude',
      'longitude',
      'map_link',
      'map_code',
      'area',
      'built_area',
      'total_area',
      'type_area_id',
      'antiquity',
      'internal_attributes',
      'external_attributes',
      'industry_attributes',
      'entities',
      'description',
      'inventory',
      'requirements',
      'views',
      'stars',
      'rating',
      'active',
      'main_document',
      'documents',
      'main_photo',
      'photos',
      'main_plan',
      'plans',
      'main_audio',
      'audios',
      'main_video',
      'videos',
      'link_youtube',
      'link_facebook',
      'title',
      'subtitle',
      'barcode',
      'qrcode',
      'accepted',
      'concept',
      'private_notes',
      'creator_id',
      'editor_id',
      'deleter_id',
    ];

    protected $dates = [
      'deleted_at'
    ];

    protected $casts = [
        'internal_attributes' => 'array',
        'external_attributes' => 'array',
        'industry_attributes' => 'array',
        'entities' => 'array',
        'documents' => 'array',
        'photos' => 'array',
        'plans' => 'array',
        'audios' => 'array',
        'videos' => 'array',
    ];

    // RELACIONES

    public function rating()
    {
      return $this->hasMany(Rating::class);
    }

    public function category()
    {
    	return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function internal_attributes()
    {
    	return $this->hasMany(InternalAttribute::class, 'internal_attributes', 'id');
    }

    public function external_attributes()
    {
    	return $this->hasMany(ExternalAttribute::class, 'external_attributes', 'id');
    }

    public function industry_attributes()
    {
    	return $this->hasMany(IndustryAttribute::class, 'industry_attributes', 'id');
    }

    public function entities()
    {
    	return $this->hasMany(Entity::class, 'entities', 'id');
    }

    public function type_direction()
    {
      return $this->belongsTo(TypeDirection::class, 'type_direction_id', 'id');
    }

    public function type_area()
    {
      return $this->belongsTo(TypeArea::class, 'type_area_id', 'id');
    }

    public function type_complex()
    {
      return $this->belongsTo(TypeComplex::class, 'type_complex_id', 'id');
    }

    public function complex()
    {
      return $this->belongsTo(Complex::class, 'complex_code', 'complex_code');
    }

    public function stratum()
    {
      return $this->belongsTo(Stratum::class, 'stratum_id', 'id');
    }

    public function status()
    {
      return $this->belongsTo(Status::class, 'status_id', 'id');
    }

    public function condition()
    {
      return $this->belongsTo(Condition::class, 'condition_id', 'id');
    }

    public function zone()
    {
      return $this->belongsTo(Zone::class, 'zone_id', 'id');
    }

    public function country()
    {
      return $this->belongsTo(Country::class, 'country_code', 'country_code');
    }

    public function state()
    {
      return $this->belongsTo(State::class, 'state_code', 'state_code');
    }

    public function city()
    {
      return $this->belongsTo(City::class, 'city_code', 'city_code');
    }

    public function neighborhood()
    {
      return $this->belongsTo(Neighborhood::class, 'neighborhood_id', 'id');
    }

    public function currency()
    {
      return $this->belongsTo(Currency::class, 'currency_id', 'id');
    }

    public function agent()
    {
      return $this->belongsTo(User::class, 'agent_id', 'id');
    }

    public function referer()
    {
      return $this->belongsTo(User::class, 'referer_id', 'id');
    }

    public function owner()
    {
      return $this->belongsTo(User::class, 'owner_id', 'id');
    }

    public function tenant()
    {
      return $this->belongsTo(User::class, 'tenant_id', 'id');
    }

    public function debtor()
    {
      return $this->belongsTo(User::class, 'debtor_id', 'id');
    }

    public function creator()
    {
      return $this->belongsTo(User::class, 'creator_id', 'id');
    }

    public function editor()
    {
      return $this->belongsTo(User::class, 'editor_id', 'id');
    }

    public function deleter()
    {
      return $this->belongsTo(User::class, 'deleter_id', 'id');
    }

    // ALMACENAMIENTO

    public function store($request)
    {
        $slug = Str::slug($request->title, '-');
        $parameters = array('[', ']','"');
        $internal_attributes = $input['internal_attributes'] = $request->input('internal_attributes');
        $internal_attributes = str_replace($internal_attributes, '', $parameters);
        $internal_attributes = serialize(sort($internal_attributes));
        $external_attributes = $input['external_attributes'] = $request->input('external_attributes');
        $external_attributes = str_replace($external_attributes, '', $parameters);
        $external_attributes = serialize(sort($external_attributes));
        $industry_attributes = $input['industry_attributes'] = $request->input('industry_attributes');
        $industry_attributes = str_replace($industry_attributes, '', $parameters);
        $industry_attributes = serialize(sort($industry_attributes));
        $entities = $input['entities'] = $request->input('entities');
        $entities = str_replace($entities, '', $parameters);
        $entities = serialize(sort($entities));
        $documents = $input['documents'] = $request->input('documents');
        $documents = str_replace($documents, '', $parameters);
        $documents = serialize(sort($documents));
        $photos = $input['photos'] = $request->input('photos');
        $photos = str_replace($photos, '', $parameters);
        $photos = serialize(sort($photos));
        $plans = $input['plans'] = $request->input('plans');
        $plans = str_replace($plans, '', $parameters);
        $plans = serialize(sort($plans));
        $videos = $input['videos'] = $request->input('videos');
        $videos = str_replace($videos, '', $parameters);
        $videos = serialize(sort($videos));
        $audios = $input['audios'] = $request->input('audios');
        $audios = str_replace($audios, '', $parameters);
        $audios = serialize(sort($audios));
        $property = self::create($request->all() + [
            'slug' => $slug,
            'internal_attributes' => $internal_attributes,
            'external_attributes' => $external_attributes,
            'industry_attributes' => $industry_attributes,
            'entities' => $entities,
            'documents' => $documents,
            'photos' => $photos,
            'plans' => $plans,
            'videos' => $videos,
            'audios' => $audios,
        ]);
        return $property;
    }

    public function my_update($request)
    {
        $slug = Str::slug($request->title, '-');
        $parameters = array('[', ']','"');
        $internal_attributes = $input['internal_attributes'] = $request->input('internal_attributes');
        $internal_attributes = str_replace($internal_attributes, '', $parameters);
        $internal_attributes = serialize(sort($internal_attributes));
        $external_attributes = $input['external_attributes'] = $request->input('external_attributes');
        $external_attributes = str_replace($external_attributes, '', $parameters);
        $external_attributes = serialize(sort($external_attributes));
        $industry_attributes = $input['industry_attributes'] = $request->input('industry_attributes');
        $industry_attributes = str_replace($industry_attributes, '', $parameters);
        $industry_attributes = serialize(sort($industry_attributes));
        $entities = $input['entities'] = $request->input('entities');
        $entities = str_replace($entities, '', $parameters);
        $entities = serialize(sort($entities));
        $documents = $input['documents'] = $request->input('documents');
        $documents = str_replace($documents, '', $parameters);
        $documents = serialize(sort($documents));
        $photos = $input['photos'] = $request->input('photos');
        $photos = str_replace($photos, '', $parameters);
        $photos = serialize(sort($photos));
        $plans = $input['plans'] = $request->input('plans');
        $plans = str_replace($plans, '', $parameters);
        $plans = serialize(sort($plans));
        $videos = $input['videos'] = $request->input('videos');
        $videos = str_replace($videos, '', $parameters);
        $videos = serialize(sort($videos));
        $audios = $input['audios'] = $request->input('audios');
        $audios = str_replace($audios, '', $parameters);
        $audios = serialize(sort($audios));
        return self::update($request->all() + [
            'slug' => $slug,
            'internal_attributes' => $internal_attributes,
            'external_attributes' => $external_attributes,
            'industry_attributes' => $industry_attributes,
            'entities' => $entities,
            'entities' => $entities,
            'documents' => $documents,
            'photos' => $photos,
            'plans' => $plans,
            'videos' => $videos,
            'audios' => $audios,
        ]);
    }

    // VALIDACION

    // RECUPERACION DE INFORMACION

    public function getRouteKeyName()
    {
        return 'slug';
    }

    // VISIBILIDAD DE INFORMACION

    public function visible_properties()
    {
      if($this->has_role(config('app.administrador_role')))
      {
        $properties = self::withTrashed()->get();
      }elseif($this->has_role(config('app.secretario_role')))
      {
        $properties = self::whereHas('roles', function($q){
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
         $properties = self::whereHas('roles', function($q){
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
         $properties = self::whereHas('roles', function($q){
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
         $properties = self::whereHas('roles', function($q){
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
         $properties = self::whereHas('roles', function($q){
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
         $properties = self::whereHas('roles', function($q){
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
         $properties = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.profesional_role')))
      {
         $properties = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.agencia_role'),
            config('app.constructora_role'),
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.agencia_role')))
      {
         $properties = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.constructora_role'),
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.constructora_role')))
      {
         $properties = self::whereHas('roles', function($q){
          $q->whereIn('slug', [
            config('app.visitante_role'),
          ]);
        })->get();
      }elseif($this->has_role(config('app.visitante_role')))
      {
        $properties = self::where('creator_id', auth()->user()->id)->get();
      }
      return $properties;
    }
    // LOG DE INFORMACION
    public function createdData()
    {
      if(!is_null($this->created_at))
      {
        $registered = $this->created_at;
        $months = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
        $created = Carbon::parse($registered);
        $month = $months[($created->format('n')) - 1];
        $published = 'día '.$created->format('d').' de '.$month.' de '.$created->format('Y');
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
        $republished = 'día '.$updated->format('d').' de '.$month.' de '.$updated->format('Y');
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
        $delpublished = 'día '.$deleted->format('d').' de '.$month.' de '.$deleted->format('Y');
        $msj = $delpublished;
      } else
      {
        $msj = 'Indefinido';
      }
      return $msj;
    }
/*
    public function code()
    {
        if(!is_null($this->code))
        {
            $code = $this->code;
            $created = $code->format('l jS \\of F Y h:i:s A');
            $msj = $created;
        } else
        {
            $msj = 'Indefinido';
        }
        return $msj;
    }
*/
    public function description_br()
    {
        if(!is_null($this->description))
        {
            $description = trim(nl2br(e($this->description)));
            $msj = $description;
        } else
        {
            $msj = 'Indefinido';
        }
        return $msj;
    }

    public function description_short()
    {
        if(!is_null($this->description))
        {
            $long = trim(nl2br(e($this->description)));
            $short = Str::limit($long, 300, '...');
            $msj = $short;
        } else
        {
            $msj = 'Indefinido';
        }
        return $msj;
    }

    public function inventory_br()
    {
        if(!is_null($this->inventory))
        {
            $inventory = trim(nl2br(e($this->inventory)));
            $msj = $inventory;
        } else
        {
            $msj = 'Indefinido';
        }
        return $msj;
    }

    public function inventory_short()
    {
        if(!is_null($this->inventory))
        {
            $long = trim(nl2br(e($this->inventory)));
            $short = Str::limit($long, 300, '...');
            $msj = $short;
        } else
        {
            $msj = 'Indefinido';
        }
        return $msj;
    }

    public function requirements_br()
    {
        if(!is_null($this->requirements))
        {
            $requirements = trim(nl2br(e($this->requirements)));
            $msj = $requirements;
        } else
        {
            $msj = 'Indefinido';
        }
        return $msj;
    }

    public function full_url(Request $request)
    {
        if(!is_null($request->fullUrl()))
        {
            $fullUrl = $request->fullUrl();
            $msj = $fullUrl;
        } else
        {
            $msj = 'Indefinido';
        }
        return $msj;
    }

    public function requirements_short()
    {
        if(!is_null($this->requirements))
        {
            $long = trim(nl2br(e($this->requirements)));
            $short = Str::limit($long, 300, '...');
            $msj = $short;
        } else
        {
            $msj = 'Indefinido';
        }
        return $msj;
    }

    public function private_notes_br()
    {
        if(!is_null($this->private_notes))
        {
            $private_notes = trim(nl2br(e($this->private_notes)));
            $msj = $private_notes;
        } else
        {
            $msj = 'Indefinido';
        }
        return $msj;
    }

    public function private_notes_short()
    {
        if(!is_null($this->private_notes))
        {
            $long = trim(nl2br(e($this->private_notes)));
            $short = Str::limit($long, 3000, '...');
            $msj = $short;
        } else
        {
            $msj = 'Indefinido';
        }
        return $msj;
    }

    public function money_sale_price()
    {
        if(!is_null($this->sale_price))
        {
            setlocale(LC_MONETARY, 'es_CO');
            $sale_price = $this->sale_price;
            $created = number_format($sale_price, 0, ',', '.');
            $msj = $created;
        } else
        {
            $msj = 'Indefinido';
        }
        return $msj;
    }

    public function money_sale_price_old()
    {
        if(!is_null($this->sale_price_old))
        {
            setlocale(LC_MONETARY, 'es_CO');
            $sale_price_old = $this->sale_price_old;
            $created = number_format($sale_price_old, 0, ',', '.');
            $msj = $created;
        } else
        {
            $msj = 'Indefinido';
        }
        return $msj;
    }

    public function money_sale_price_range()
    {
        if(!is_null($this->sale_price_range))
        {
            setlocale(LC_MONETARY, 'es_CO');
            $sale_price_range = $this->sale_price_range;
            $created = number_format($sale_price_range, 0, ',', '.');
            $msj = $created;
        } else
        {
            $msj = 'Indefinido';
        }
        return $msj;
    }

    public function money_rental_price()
    {
        if(!is_null($this->rental_price))
        {
            setlocale(LC_MONETARY, 'es_CO');
            $rental_price = $this->rental_price;
            $created = number_format($rental_price, 0, ',', '.');
            $msj = $created;
        } else
        {
            $msj = 'Indefinido';
        }
        return $msj;
    }

    public function money_rental_price_old()
    {
        if(!is_null($this->rental_price_old))
        {
            setlocale(LC_MONETARY, 'es_CO');
            $rental_price_old = $this->rental_price_old;
            $created = number_format($rental_price_old, 0, ',', '.');
            $msj = $created;
        } else
        {
            $msj = 'Indefinido';
        }
        return $msj;
    }

    public function money_rental_price_range()
    {
        if(!is_null($this->rental_price_range))
        {
            setlocale(LC_MONETARY, 'es_CO');
            $rental_price_range = $this->rental_price_range;
            $created = number_format($rental_price_range, 0, ',', '.');
            $msj = $created;
        } else
        {
            $msj = 'Indefinido';
        }
        return $msj;
    }

    public function money_administration_price()
    {
        if(!is_null($this->administration_price))
        {
            setlocale(LC_MONETARY, 'es_CO');
            $administration_price = $this->administration_price;
            $created = number_format($administration_price, 0, ',', '.');
            $msj = $created;
        } else
        {
            $msj = 'Indefinido';
        }
        return $msj;
    }

    public function money_swap_price()
    {
        if(!is_null($this->swap_price))
        {
            setlocale(LC_MONETARY, 'es_CO');
            $swap_price = $this->swap_price;
            $created = number_format($swap_price, 0, ',', '.');
            $msj = $created;
        } else
        {
            $msj = 'Indefinido';
        }
        return $msj;
    }

    public function antiquity()
    {
        if(!is_null($this->antiquity))
        {
            $antiquity = $this->antiquity;
            $built = date('Y') - $antiquity;
            $concat = (($built > 1)? $built.' Años' : $built.' Año');
            $msj = $concat;
        } else
        {
            $msj = 'Indefinido';
        }
        return $msj;
    }


    public function setAttributeInternalAttribute($value)
    {
        $this->internalattributes['internalattributes'] = json_encode($value);
    }

    public function getAttributeInternalAttribute($value)
    {
        return $this->internalattributes['internalattributes'] = json_decode($value);
    }

    public function setAttributeExternalAttribute($value)
    {
        $this->externalattributes['externalattributes'] = json_encode($value);
    }

    public function getAttributeExternalAttribute($value)
    {
        return $this->externalattributes['externalattributes'] = json_decode($value);
    }

    public function setAttributeIndustryAttribute($value)
    {
        $this->industryattributes['industryattributes'] = json_encode($value);
    }

    public function getAttributeIndustryAttribute($value)
    {
        return $this->industryattributes['industryattributes'] = json_decode($value);
    }

    public function setEntityAttribute($value)
    {
        $this->attributes['entities'] = json_encode($value);
    }

    public function getEntityAttribute($value)
    {
        return $this->attributes['entities'] = json_decode($value);
    }

    // VISTAS

    public function edit_view($view = null)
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

    // OTRAS OPERACIONES
}
