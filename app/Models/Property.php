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
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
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
      'admin_included',
      'featured',
      'furnished',
      'negotiable',
      'discounted',
      'has_deposit',
      'pets_allowed',
      'coexistence_manual',
      'utilities_included',
      'private_security',
      'accepts_financing',
      'accepts_swap',
      'immediate_delivery',
      'is_new_project',
      'short_term_rental',
      'deed_ready',
      'valid_appraisal',
      'shared_commission',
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
      'agents_ids',
      'owners_ids',
      'referers_ids',
      'tenants_ids',
      'debtors_ids',
      'bedrooms',
      'bathrooms',
      'garages',
      'country_code',
      'state_code',
      'city_code',
      'neighborhood_code',
      'type_complex_id',
      'complex_code',
      'copropiedad_id',
      'is_ph',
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
      'title_flag',
      'title',
      'subtitle',
      'barcode',
      'qrcode',
      'accepted',
      'concept',
      'private_notes',
      'visits',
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
        'photos' => 'array',
        'agents_ids' => 'array',
        'owners_ids' => 'array',
        'referers_ids' => 'array',
        'tenants_ids' => 'array',
        'debtors_ids' => 'array',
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

    public function copropiedad()
    {
      return $this->belongsTo(Complex::class, 'copropiedad_id', 'id');
    }

    protected static bool $phSchemaChecked = false;

    /**
     * Garantiza idempotentemente las columnas `is_ph` y `copropiedad_id` en `properties`.
     */
    public static function ensurePhSchemaReady(): void
    {
      if (self::$phSchemaChecked) {
        return;
      }
      self::$phSchemaChecked = true;

      try {
        if (!Schema::hasTable('properties')) {
          return;
        }
        $needIsPh = !Schema::hasColumn('properties', 'is_ph');
        $needCopId = !Schema::hasColumn('properties', 'copropiedad_id');
        if ($needIsPh || $needCopId) {
          Schema::table('properties', function (\Illuminate\Database\Schema\Blueprint $table) use ($needIsPh, $needCopId) {
            if ($needIsPh) {
              $table->string('is_ph', 5)->nullable()->after('complex_code');
            }
            if ($needCopId) {
              $table->unsignedBigInteger('copropiedad_id')->nullable()->after('is_ph')->index();
            }
          });
        }
      } catch (\Throwable $e) {
      }
    }

    /**
     * Resuelve la Copropiedad / Propiedad Horizontal vinculada al inmueble (por `copropiedad_id` o `complex_code`).
     */
    public function resolvedCopropiedad(): ?Complex
    {
      try {
        Complex::ensureSchemaReady();
        if (!empty($this->copropiedad_id)) {
          if ($this->relationLoaded('copropiedad') && $this->copropiedad) {
            return $this->copropiedad;
          }
          $byId = Complex::withTrashed()->find((int) $this->copropiedad_id);
          if ($byId) {
            return $byId;
          }
        }
        if (!empty($this->complex_code)) {
          if ($this->relationLoaded('complex') && $this->complex) {
            return $this->complex;
          }
          $byCode = Complex::withTrashed()->where('complex_code', $this->complex_code)->first();
          if ($byCode) {
            return $byCode;
          }
        }
      } catch (\Throwable $e) {
      }
      return null;
    }

    /**
     * Indica si el inmueble se encuentra bajo Régimen de Propiedad Horizontal (Ley 675/2001).
     */
    public function isPhProperty(): bool
    {
      if (($this->is_ph ?? '') === 'Si') {
        return true;
      }
      if (($this->is_ph ?? '') === 'No') {
        return false;
      }
      if (!empty($this->copropiedad_id) || !empty($this->complex_code)) {
        return true;
      }
      if (is_numeric($this->administration_price) && (float) $this->administration_price > 0) {
        return true;
      }
      return false;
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

    public function neighborhoodByCode()
    {
      return $this->belongsTo(Neighborhood::class, 'neighborhood_code', 'neighborhood_code');
    }

    public function publicServices()
    {
      return $this->hasMany(PropertyPublicService::class, 'property_id', 'id')
          ->orderBy('sort_order', 'ASC')
          ->orderBy('id', 'ASC');
    }

    public function resolvedNeighborhood()
    {
      if (!empty($this->neighborhood_code)) {
        $byCode = $this->neighborhoodByCode;
        if ($byCode) {
          return $byCode;
        }
      }
      if (!empty($this->neighborhood_id)) {
        return $this->neighborhood;
      }
      return null;
    }

    public function photoList(): array
    {
      return $this->mediaList('photos');
    }

    public function mediaList(string $field): array
    {
      $raw = $this->getAttribute($field);
      if (empty($raw)) {
        return [];
      }

      $items = [];
      if (is_array($raw)) {
        $items = $raw;
      } elseif (is_string($raw)) {
        $trimmedRaw = trim($raw);
        if ($trimmedRaw === '' || in_array(strtolower($trimmedRaw), ['null', 'undefined', 'none', 'n/a', 'false', '[]', '{}'], true)) {
          return [];
        }
        $decoded = json_decode($trimmedRaw, true);
        if (json_last_error() === JSON_ERROR_NONE) {
          if (is_array($decoded)) {
            $items = $decoded;
          } elseif (is_string($decoded)) {
            $items = [$decoded];
          } else {
            return [];
          }
        } else {
          $items = explode(',', $trimmedRaw);
        }
      }

      $invalidSentinels = ['', 'null', 'undefined', 'none', 'n/a', 'false', 'true', '0', '[]', '{}', '[object object]'];

      return array_values(array_unique(array_filter(array_map(function ($item) use ($invalidSentinels) {
        if (!is_string($item) && !is_numeric($item)) {
          return null;
        }
        $clean = trim((string) $item, " \t\n\r\0\x0B\"'[]\\");
        if ($clean === '' || in_array(strtolower($clean), $invalidSentinels, true)) {
          return null;
        }
        $base = basename($clean);
        if ($base === '' || in_array(strtolower($base), $invalidSentinels, true) || strpos($base, '.') === false) {
          return null;
        }
        return $base;
      }, $items))));
    }

    protected static bool $extendedColumnsEnsured = false;

    public static function extendedPeopleColumns(): array
    {
      return [
        'agents_ids',
        'owners_ids',
        'referers_ids',
        'tenants_ids',
        'debtors_ids',
      ];
    }

    public static function extendedPeopleMap(): array
    {
      return [
        'agent' => ['scalar' => 'agent_id', 'array' => 'agents_ids'],
        'owner' => ['scalar' => 'owner_id', 'array' => 'owners_ids'],
        'referer' => ['scalar' => 'referer_id', 'array' => 'referers_ids'],
        'tenant' => ['scalar' => 'tenant_id', 'array' => 'tenants_ids'],
        'debtor' => ['scalar' => 'debtor_id', 'array' => 'debtors_ids'],
      ];
    }

    /**
     * Devuelve todos los IDs de personas asociadas a un rol ('agent', 'owner', 'referer', 'tenant', 'debtor')
     * combinando el campo principal escalar y el arreglo múltiple sin duplicados.
     */
    public function resolvedPersonIds(string $role): array
    {
      $map = self::extendedPeopleMap();
      if (!isset($map[$role])) {
        return [];
      }

      $ids = [];
      $scalarVal = $this->getAttribute($map[$role]['scalar']);
      if (is_numeric($scalarVal) && (int) $scalarVal > 0) {
        $ids[] = (int) $scalarVal;
      }

      $arrVal = $this->getAttribute($map[$role]['array']);
      if (is_string($arrVal)) {
        $decoded = json_decode($arrVal, true);
        $arrVal = is_array($decoded) ? $decoded : [];
      }
      if (is_array($arrVal)) {
        foreach ($arrVal as $v) {
          if (is_numeric($v) && (int) $v > 0 && !in_array((int) $v, $ids, true)) {
            $ids[] = (int) $v;
          }
        }
      }

      return array_values($ids);
    }

    protected array $resolvedPeopleCache = [];

    /**
     * Devuelve la colección ordenada de usuarios asociados a un rol de persona del inmueble
     * ('agent', 'owner', 'referer', 'tenant', 'debtor') con caché en memoria por instancia.
     */
    public function resolvedPeople(string $role)
    {
      if (array_key_exists($role, $this->resolvedPeopleCache)) {
        return $this->resolvedPeopleCache[$role];
      }

      $ids = $this->resolvedPersonIds($role);
      if (empty($ids)) {
        $fallback = collect();
        if ($role === 'agent') {
          $ag = ($this->relationLoaded('agent') && $this->agent && !$this->agent->trashed())
            ? $this->agent
            : \App\Services\UserAuthorityTransferService::resolveDefaultAuthorityUser();
          if ($ag) {
            $fallback->push($ag);
          }
        }
        return $this->resolvedPeopleCache[$role] = $fallback;
      }

      try {
        $cols = ['id', 'name', 'last_name', 'fullname', 'document', 'email', 'phone', 'photo', 'active', 'deleted_at'];
        foreach (['slug', 'code', 'phone_two', 'email_two', 'description'] as $optCol) {
          if (Schema::hasColumn('users', $optCol)) {
            $cols[] = $optCol;
          }
        }
        $users = User::withTrashed()
          ->whereIn('id', $ids)
          ->get($cols)
          ->keyBy('id');

        $ordered = collect();
        foreach ($ids as $id) {
          if ($users->has($id)) {
            $u = $users->get($id);
            // Para agentes públicos: excluir usuarios eliminados (se respalda con ID #1 si no queda ninguno activo)
            if ($role === 'agent' && $u->trashed()) {
              continue;
            }
            $ordered->push($u);
          }
        }
        if ($role === 'agent' && $ordered->isEmpty()) {
          $defAuth = \App\Services\UserAuthorityTransferService::resolveDefaultAuthorityUser();
          if ($defAuth) {
            $ordered->push($defAuth);
          }
        }
        return $this->resolvedPeopleCache[$role] = $ordered;
      } catch (\Throwable $e) {
        return $this->resolvedPeopleCache[$role] = collect();
      }
    }

    public function resolvedAgents()
    {
      return $this->resolvedPeople('agent');
    }

    public function resolvedOwners()
    {
      return $this->resolvedPeople('owner');
    }

    public function resolvedTenants()
    {
      return $this->resolvedPeople('tenant');
    }

    public function resolvedDebtors()
    {
      return $this->resolvedPeople('debtor');
    }

    public function resolvedReferers()
    {
      return $this->resolvedPeople('referer');
    }

    public function hasMultipleAgents(): bool
    {
      return count($this->resolvedPersonIds('agent')) > 1;
    }

    public function resolvedAgentNames(string $separator = ', '): string
    {
      $agents = $this->resolvedAgents();
      if ($agents->isEmpty()) {
        return optional($this->agent)->fullname ?: optional($this->agent)->name ?: 'Sin asignar';
      }
      return $agents
        ->map(fn($u) => trim((string) ($u->fullname ?: trim(($u->name ?? '') . ' ' . ($u->last_name ?? '')))))
        ->filter()
        ->implode($separator);
    }

    public static function extendedCommercialColumns(): array
    {
      return [
        'has_deposit',
        'pets_allowed',
        'coexistence_manual',
        'utilities_included',
        'private_security',
        'accepts_financing',
        'accepts_swap',
        'immediate_delivery',
        'is_new_project',
        'short_term_rental',
        'deed_ready',
        'valid_appraisal',
        'shared_commission',
      ];
    }

    /**
     * Metadatos de las opciones comerciales y de convivencia (DRY entre backoffice y frontoffice).
     */
    public static function commercialOptionsMeta(): array
    {
      return [
        'has_deposit' => [
          'label' => 'Depósito / Cuarto Útil',
          'short' => 'Depósito / Bodega',
          'group' => 'coexistence',
          'scope' => 'both',
          'public' => true,
          'mat_icon' => 'archive',
          'fa_icon' => 'fa-archive',
          'hint' => 'Cuenta con depósito o cuarto útil',
        ],
        'pets_allowed' => [
          'label' => 'Acepta Mascotas',
          'short' => 'Pet Friendly',
          'group' => 'coexistence',
          'scope' => 'both',
          'public' => true,
          'mat_icon' => 'pets',
          'fa_icon' => 'fa-paw',
          'hint' => 'Permite tenencia de mascotas',
        ],
        'coexistence_manual' => [
          'label' => 'Manual de Convivencia (PH)',
          'short' => 'Manual de Convivencia',
          'group' => 'coexistence',
          'scope' => 'both',
          'public' => true,
          'mat_icon' => 'gavel',
          'fa_icon' => 'fa-book',
          'hint' => 'Reglamento / manual de Propiedad Horizontal',
        ],
        'utilities_included' => [
          'label' => 'Servicios Incluidos',
          'short' => 'Servicios Incluidos',
          'group' => 'coexistence',
          'scope' => 'rental',
          'public' => true,
          'mat_icon' => 'flash_on',
          'fa_icon' => 'fa-bolt',
          'hint' => 'Servicios públicos incluidos en el canon de arriendo',
        ],
        'private_security' => [
          'label' => 'Vigilancia / Portería 24/7',
          'short' => 'Vigilancia 24/7',
          'group' => 'coexistence',
          'scope' => 'both',
          'public' => true,
          'mat_icon' => 'security',
          'fa_icon' => 'fa-shield',
          'hint' => 'Seguridad privada o portería 24 horas',
        ],
        'short_term_rental' => [
          'label' => 'Permite Renta Corta / Turística',
          'short' => 'Renta Corta / Airbnb',
          'group' => 'coexistence',
          'scope' => 'rental',
          'public' => true,
          'mat_icon' => 'flight_takeoff',
          'fa_icon' => 'fa-suitcase',
          'hint' => 'Apto para estadías cortas o alquiler turístico',
        ],
        'accepts_financing' => [
          'label' => 'Acepta Crédito / Subsidio',
          'short' => 'Crédito / Subsidio',
          'group' => 'commercial',
          'scope' => 'sale',
          'public' => true,
          'mat_icon' => 'account_balance',
          'fa_icon' => 'fa-university',
          'hint' => 'Financiación bancaria, leasing o subsidio de vivienda',
        ],
        'accepts_swap' => [
          'label' => 'Acepta Permuta',
          'short' => 'Acepta Permuta',
          'group' => 'commercial',
          'scope' => 'sale',
          'public' => true,
          'mat_icon' => 'swap_horiz',
          'fa_icon' => 'fa-exchange',
          'hint' => 'Recibe inmueble o vehículo en parte de pago',
        ],
        'immediate_delivery' => [
          'label' => 'Entrega Inmediata',
          'short' => 'Entrega Inmediata',
          'group' => 'commercial',
          'scope' => 'both',
          'public' => true,
          'mat_icon' => 'vpn_key',
          'fa_icon' => 'fa-key',
          'hint' => 'Disponible para ocupación o traspaso inmediato',
        ],
        'is_new_project' => [
          'label' => 'Para Estrenar / Nuevo',
          'short' => 'Para Estrenar',
          'group' => 'commercial',
          'scope' => 'sale',
          'public' => true,
          'mat_icon' => 'new_releases',
          'fa_icon' => 'fa-star',
          'hint' => 'Inmueble nuevo o proyecto sobre planos/estrenar',
        ],
        'deed_ready' => [
          'label' => 'Escrituras / Papeles al Día',
          'short' => 'Papeles al Día',
          'group' => 'commercial',
          'scope' => 'sale',
          'public' => true,
          'mat_icon' => 'assignment_turned_in',
          'fa_icon' => 'fa-file-text-o',
          'hint' => 'Tradición y documentación lista para escrituración',
        ],
        'valid_appraisal' => [
          'label' => '¿Tiene Avalúo Vigente?',
          'short' => 'Avalúo Vigente',
          'group' => 'commercial',
          'scope' => 'sale',
          'public' => true,
          'mat_icon' => 'assessment',
          'fa_icon' => 'fa-line-chart',
          'hint' => 'Cuenta con avalúo comercial vigente',
        ],
        'shared_commission' => [
          'label' => 'Comparte Comisión (Colegaje)',
          'short' => 'Comparte Comisión',
          'group' => 'commercial',
          'scope' => 'both',
          'public' => false,
          'mat_icon' => 'group_work',
          'fa_icon' => 'fa-users',
          'hint' => 'Uso interno: disponible para colegaje con otros agentes',
        ],
      ];
    }

    protected static ?array $statusModesCache = null;

    public static function clearStatusModesCache(): void
    {
      self::$statusModesCache = null;
    }

    /**
     * Mapa cacheado por petición: [status_id => 'rental'|'sale'|'both'|'swap'|'other']
     */
    public static function statusModesMap(): array
    {
      if (self::$statusModesCache !== null) {
        return self::$statusModesCache;
      }

      $map = [];
      try {
        if (Schema::hasTable('status')) {
          $rows = Status::withTrashed()->get(['id', 'name']);
          foreach ($rows as $row) {
            $map[(int) $row->id] = Status::classifyName($row->name, (int) $row->id);
          }
        }
      } catch (\Throwable $e) {
        $map = [];
      }

      if (empty($map)) {
        $map = [1 => 'rental', 2 => 'sale'];
      }

      return self::$statusModesCache = $map;
    }

    /** IDs de estado que incluyen operación de Arriendo (Solo Arriendo + Vendo y Arriendo). */
    public static function rentalStatusIds(): array
    {
      $ids = [];
      foreach (self::statusModesMap() as $id => $mode) {
        if ($mode === 'rental' || $mode === 'both') {
          $ids[] = (int) $id;
        }
      }
      return !empty($ids) ? array_values(array_unique($ids)) : [1];
    }

    /** IDs de estado que incluyen operación de Venta (Solo Venta + Vendo y Arriendo). */
    public static function saleStatusIds(): array
    {
      $ids = [];
      foreach (self::statusModesMap() as $id => $mode) {
        if ($mode === 'sale' || $mode === 'both') {
          $ids[] = (int) $id;
        }
      }
      return !empty($ids) ? array_values(array_unique($ids)) : [2];
    }

    /** IDs de estado duales (Vendo y Arriendo simultáneos). */
    public static function dualStatusIds(): array
    {
      $ids = [];
      foreach (self::statusModesMap() as $id => $mode) {
        if ($mode === 'both') {
          $ids[] = (int) $id;
        }
      }
      return array_values(array_unique($ids));
    }

    /** IDs de estado publicables en mapa y vitrinas (Arriendo, Venta y Vendo y Arriendo). */
    public static function publishableStatusIds(): array
    {
      return array_values(array_unique(array_merge(self::rentalStatusIds(), self::saleStatusIds())));
    }

    public function operationMode(): string
    {
      if ($this->relationLoaded('status') && $this->status) {
        return Status::classifyName($this->status->name, (int) $this->status_id);
      }
      $map = self::statusModesMap();
      if (isset($map[(int) $this->status_id])) {
        return $map[(int) $this->status_id];
      }
      return Status::classifyById($this->status_id);
    }

    public function isRentalOperation(): bool
    {
      return in_array($this->operationMode(), ['rental', 'both'], true);
    }

    public function isSaleOperation(): bool
    {
      return in_array($this->operationMode(), ['sale', 'both'], true);
    }

    public function isDualOperation(): bool
    {
      return $this->operationMode() === 'both';
    }

    public function optionAppliesToOperation(string $scope): bool
    {
      $mode = $this->operationMode();
      if ($scope === 'both' || $mode === 'both' || $mode === 'other' || $mode === 'swap') {
        return true;
      }
      return $scope === $mode;
    }

    /** IDs de estado compatibles al buscar inmuebles similares. */
    public function compatibleStatusIds(): array
    {
      $mode = $this->operationMode();
      if ($mode === 'both') {
        return self::publishableStatusIds();
      }
      if ($mode === 'rental') {
        return self::rentalStatusIds();
      }
      if ($mode === 'sale') {
        return self::saleStatusIds();
      }
      return $this->status_id ? [(int) $this->status_id] : self::publishableStatusIds();
    }

    /**
     * Resumen compacto de precio coherente con el estado de gestión (Arriendo, Venta o Dual).
     */
    public function formattedPriceSummary(string $preferredMode = 'auto', ?string $currencySymbol = null): string
    {
      $sym = $currencySymbol !== null ? $currencySymbol : (optional($this->currency)->symbol ?: '$');
      $hasSale = is_numeric($this->sale_price) && (float) $this->sale_price > 0;
      $hasRental = is_numeric($this->rental_price) && (float) $this->rental_price > 0;

      if ($preferredMode === 'sale' && $hasSale) {
        return $sym . $this->money_sale_price();
      }
      if ($preferredMode === 'rental' && $hasRental) {
        return $sym . $this->money_rental_price() . '/mes';
      }

      if ($this->isDualOperation() && $hasSale && $hasRental) {
        return 'Venta: ' . $sym . $this->money_sale_price() . ' · Arr: ' . $sym . $this->money_rental_price() . '/mes';
      }
      if ($this->isRentalOperation() && $hasRental) {
        return $sym . $this->money_rental_price() . '/mes';
      }
      if ($this->isSaleOperation() && $hasSale) {
        return $sym . $this->money_sale_price();
      }

      if ($hasRental) {
        return $sym . $this->money_rental_price() . '/mes';
      }
      if ($hasSale) {
        return $sym . $this->money_sale_price();
      }

      return 'Consultar';
    }

    /**
     * Genera las 4 variantes de título persuasivo basadas en TODOS los campos,
     * opciones comerciales y atributos seleccionados del inmueble.
     *
     * @return array<string, string> ['persuasive' => ..., 'premium' => ..., 'opportunity' => ..., 'seo' => ...]
     */
    public function buildPersuasiveTitleVariants(): array
    {
      $mode = $this->operationMode();
      $statusName = trim((string) optional($this->status)->name);
      $catName = trim((string) optional($this->category)->name) ?: 'Inmueble';
      $condName = trim((string) optional($this->condition)->name);
      $zoneName = trim((string) optional($this->zone)->name);
      $stratumName = trim((string) optional($this->stratum)->name);
      $areaSym = trim((string) optional($this->type_area)->symbol) ?: 'm²';

      $nbObj = $this->resolvedNeighborhood();
      $nbName = trim((string) optional($nbObj)->neighborhood_name);
      $cityName = trim((string) optional($this->city)->city_name);
      $stateName = trim((string) optional($this->state)->state_name);
      $typeComplexName = trim((string) optional($this->type_complex)->name);
      $complexRawName = trim((string) optional($this->complex)->complex_name);

      // Género gramatical de la categoría en español
      $catLower = mb_strtolower($catName, 'UTF-8');
      $catAscii = strtr($catLower, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ñ' => 'n']);
      $isFem = (bool) preg_match('/\b(casa|finca|oficina|bodega|parcela|habitacion|cabana|mansion|quinta|torre|nave|plaza|clinica|estacion|granja|hacienda|suite|villa|terraza|tienda|vivienda|propiedad)\b/', $catAscii);
      $isCommercial = (bool) preg_match('/\b(local|oficina|bodega|lote|terreno|edificio|consultorio|hotel|deposito|predio|galpon|kiosco|parqueadero|garaje|nave)\b/', $catAscii);
      $isLand = (bool) preg_match('/\b(lote|terreno|parcela|predio)\b/', $catAscii);

      // Operación natural
      if ($mode === 'both') {
        $opPhrase = 'en Venta y Arriendo';
        $opLead = 'Venta y Arriendo';
      } elseif ($mode === 'rental') {
        $opPhrase = 'en Arriendo';
        $opLead = 'Arriendo';
      } elseif ($mode === 'sale') {
        $opPhrase = 'en Venta';
        $opLead = 'Venta';
      } elseif ($mode === 'swap') {
        $opPhrase = 'en Permuta';
        $opLead = 'Permuta';
      } else {
        $opPhrase = $statusName !== '' ? ('(' . $statusName . ')') : '';
        $opLead = $statusName !== '' ? $statusName : 'Disponible';
      }

      // Complejo sin duplicar prefijo (ej: evitar "Conjunto Conjunto El Escorial")
      $complexPart = '';
      if ($complexRawName !== '') {
        if ($typeComplexName !== '' && mb_stripos($complexRawName, $typeComplexName, 0, 'UTF-8') !== 0) {
          $complexPart = $typeComplexName . ' ' . $complexRawName;
        } else {
          $complexPart = $complexRawName;
        }
      }

      // Ubicación natural y compacta
      $locParts = [];
      if ($complexPart !== '') {
        $locParts[] = $complexPart;
      }
      if ($nbName !== '' && ($complexPart === '' || mb_stripos($complexPart, $nbName, 0, 'UTF-8') === false)) {
        $locParts[] = $nbName;
      }
      if ($cityName !== '') {
        $locParts[] = $cityName;
      } elseif ($stateName !== '') {
        $locParts[] = $stateName;
      }
      $locationPhrase = !empty($locParts) ? ('en ' . implode(', ', array_slice($locParts, 0, 3))) : '';

      // Señales de precio rebajado y antigüedad
      $salePrice = is_numeric($this->sale_price) ? (float) $this->sale_price : 0.0;
      $saleOld = is_numeric($this->sale_price_old) ? (float) $this->sale_price_old : 0.0;
      $rentPrice = is_numeric($this->rental_price) ? (float) $this->rental_price : 0.0;
      $rentOld = is_numeric($this->rental_price_old) ? (float) $this->rental_price_old : 0.0;
      $isDiscounted = ($this->isSaleOperation() && $salePrice > 0 && $saleOld > $salePrice)
        || ($this->isRentalOperation() && $rentPrice > 0 && $rentOld > $rentPrice);

      $rawAnt = $this->getAttributes()['antiquity'] ?? null;
      $antYear = (is_numeric($rawAnt) && (int) $rawAnt >= 1900) ? (int) $rawAnt : null;
      $curYear = (int) date('Y');
      $condAscii = strtr(mb_strtolower($condName, 'UTF-8'), ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u']);
      $isBrandNew = ($this->optionAppliesToOperation('sale') && ($this->is_new_project ?? 'No') === 'Si')
        || ($antYear !== null && $antYear >= $curYear)
        || (bool) preg_match('/estrenar|nuevo|nueva|proyecto|planos/', $condAscii);
      $isRemodeled = (bool) preg_match('/remodelad|renovad/', $condAscii);
      $isCampestre = (bool) preg_match('/campestre|rural/', strtr(mb_strtolower($zoneName . ' ' . $catName, 'UTF-8'), ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u']));

      // Especificaciones principales
      $totalArea = is_numeric($this->total_area) ? (float) $this->total_area : 0.0;
      $areaText = $totalArea > 0
        ? ((fmod($totalArea, 1.0) == 0.0 ? number_format($totalArea, 0, ',', '.') : rtrim(rtrim(number_format($totalArea, 2, ',', '.'), '0'), ',')) . ' ' . $areaSym)
        : '';
      $beds = (int) ($this->bedrooms ?? 0);
      $baths = (int) ($this->bathrooms ?? 0);
      $garages = (int) ($this->garages ?? 0);

      $specs = [];
      if (!$isLand && !$isCommercial && $beds > 0) {
        $specs[] = $beds . ($beds === 1 ? ' Alcoba' : ' Alcobas');
      }
      if ($areaText !== '') {
        $specs[] = $areaText;
      }
      if (!$isLand && $baths > 0 && count($specs) < 3) {
        $specs[] = $baths . ($baths === 1 ? ' Baño' : ' Baños');
      }
      if (!$isLand && $garages > 0 && count($specs) < 3) {
        $specs[] = $garages . ($garages === 1 ? ' Garaje' : ' Garajes');
      }
      if ($isLand && $stratumName !== '' && count($specs) < 2) {
        $specs[] = 'Estrato ' . $stratumName;
      }
      $specsCompact = implode(', ', array_slice($specs, 0, 3));

      // Ventajas comerciales y de convivencia (100% coherentes con el modo de operación)
      $perks = [];
      if (($this->furnished ?? 'No') === 'Si') {
        $perks[] = $isFem ? 'Amoblada' : 'Amoblado';
      }
      if ($this->isRentalOperation() && ($this->admin_included ?? 'No') === 'Si') {
        $perks[] = 'Admon Incluida';
      }
      if ($this->isRentalOperation() && ($this->utilities_included ?? 'No') === 'Si') {
        $perks[] = 'Servicios Incluidos';
      }
      if ($this->isSaleOperation() && ($this->valid_appraisal ?? 'No') === 'Si') {
        $perks[] = 'Avalúo Vigente';
      }
      if ($this->isSaleOperation() && ($this->accepts_financing ?? 'No') === 'Si') {
        $perks[] = 'Apto Crédito';
      }
      if ($this->isSaleOperation() && ($this->accepts_swap ?? 'No') === 'Si') {
        $perks[] = 'Acepta Permuta';
      }
      if (($this->pets_allowed ?? 'No') === 'Si') {
        $perks[] = 'Pet Friendly';
      }
      if ($this->isSaleOperation() && ($this->deed_ready ?? 'No') === 'Si') {
        $perks[] = 'Papeles al Día';
      }
      if (($this->private_security ?? 'No') === 'Si') {
        $perks[] = 'Vigilancia 24/7';
      }
      if ($this->isRentalOperation() && ($this->short_term_rental ?? 'No') === 'Si') {
        $perks[] = 'Renta Corta';
      }
      if (($this->immediate_delivery ?? 'No') === 'Si') {
        $perks[] = 'Entrega Inmediata';
      }
      if (($this->negotiable ?? 'No') === 'Si') {
        $perks[] = 'Negociable';
      }

      // Mejores atributos seleccionados (Internos / Externos / Sector) priorizados por atractivo comercial
      $topAttrs = [];
      try {
        $attrNames = [];
        $intIds = array_values(array_filter(array_map('intval', is_array($this->internal_attributes) ? $this->internal_attributes : [])));
        $extIds = array_values(array_filter(array_map('intval', is_array($this->external_attributes) ? $this->external_attributes : [])));
        $indIds = array_values(array_filter(array_map('intval', is_array($this->industry_attributes) ? $this->industry_attributes : [])));

        if (!empty($intIds) && Schema::hasTable('internal_attributes')) {
          $attrNames = array_merge($attrNames, InternalAttribute::whereIn('id', $intIds)->pluck('name')->all());
        }
        if (!empty($extIds) && Schema::hasTable('external_attributes')) {
          $attrNames = array_merge($attrNames, ExternalAttribute::whereIn('id', $extIds)->pluck('name')->all());
        }
        if (!empty($indIds) && Schema::hasTable('industry_attributes')) {
          $attrNames = array_merge($attrNames, IndustryAttribute::whereIn('id', $indIds)->pluck('name')->all());
        }

        $priorityMatchers = [
          'piscina', 'jacuzzi', 'terraza', 'vista panoram', 'domotica', 'panel solar',
          'balcon', 'gimnasio', 'ascensor', 'zona bbq', 'bbq', 'aire acondicionado',
          'conjunto cerrado', 'jardin', 'zonas verdes', 'parqueadero cubierto', 'doble garaje',
          'estudio', 'cocina integral', 'porteria', 'vigilancia', 'salon comunal', 'cancha',
        ];

        $scored = [];
        foreach (array_unique(array_filter(array_map('trim', $attrNames))) as $aName) {
          if (mb_strlen($aName, 'UTF-8') > 28) {
            continue;
          }
          $aNorm = strtr(mb_strtolower($aName, 'UTF-8'), ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u']);
          $rank = 999;
          foreach ($priorityMatchers as $idx => $needle) {
            if (strpos($aNorm, $needle) !== false) {
              $rank = $idx;
              break;
            }
          }
          $scored[] = ['name' => $aName, 'rank' => $rank];
        }
        usort($scored, fn($a, $b) => $a['rank'] <=> $b['rank']);
        foreach (array_slice($scored, 0, 2) as $item) {
          $topAttrs[] = $item['name'];
        }
      } catch (\Throwable $e) {
        $topAttrs = [];
      }

      $attrHighlight = '';
      if (count($topAttrs) >= 2) {
        $attrHighlight = 'con ' . $topAttrs[0] . ' y ' . $topAttrs[1];
      } elseif (count($topAttrs) === 1) {
        $attrHighlight = 'con ' . $topAttrs[0];
      }

      // Adjetivo de impacto respetando género gramatical y tipo de inmueble
      if ($isBrandNew) {
        $adjMain = $isFem ? 'Moderna' : 'Moderno';
        $hookEmotion = '¡Para Estrenar!';
      } elseif ($isRemodeled) {
        $adjMain = $isFem ? 'Remodelada' : 'Remodelado';
        $hookEmotion = '¡Impecable!';
      } elseif (($this->exclusive ?? 'No') === 'Si') {
        $adjMain = $isFem ? 'Exclusiva' : 'Exclusivo';
        $hookEmotion = '¡Exclusivo!';
      } elseif ($isDiscounted) {
        $adjMain = $isFem ? 'Amplia' : 'Amplio';
        $hookEmotion = '¡Precio Rebajado!';
      } elseif ($isLand) {
        $adjMain = 'Excelente';
        $hookEmotion = $mode === 'both' ? '¡Doble Oportunidad!' : '¡Inversión con Proyección!';
      } elseif ($isCommercial) {
        $adjMain = $isFem ? 'Estratégica' : 'Estratégico';
        $hookEmotion = $mode === 'rental' ? '¡Impulsa tu Negocio!' : ($mode === 'both' ? '¡Doble Oportunidad!' : '¡Alta Rentabilidad!');
      } elseif ($isCampestre) {
        $adjMain = $isFem ? 'Encantadora' : 'Encantador';
        $hookEmotion = '¡Refugio Ideal!';
      } elseif (($this->featured ?? 'No') === 'Si') {
        $adjMain = 'Espectacular';
        $hookEmotion = $mode === 'both' ? '¡Doble Oportunidad!' : '¡Oportunidad Destacada!';
      } else {
        $adjMain = ($totalArea >= 140 || $beds >= 3)
          ? ($isFem ? 'Amplia' : 'Amplio')
          : ($isFem ? 'Acogedora' : 'Acogedor');
        if ($mode === 'both') {
          $hookEmotion = '¡Doble Oportunidad!';
        } elseif ($mode === 'rental') {
          $hookEmotion = $isCommercial ? '¡Impulsa tu Negocio!' : '¡Tu Nuevo Espacio!';
        } else {
          $hookEmotion = $isCommercial ? '¡Inversión Inteligente!' : '¡Excelente Oportunidad!';
        }
      }

      $catWithTag = $catName;
      if ($isCampestre && mb_stripos($catName, 'campestre', 0, 'UTF-8') === false && mb_stripos($catName, 'finca', 0, 'UTF-8') === false) {
        $catWithTag .= ' Campestre';
      }

      $topTwoPerks = implode(' y ', array_slice($perks, 0, 2));
      $topOnePerk = $perks[0] ?? '';

      $fitTitle = function (array $segments, int $maxLen = 175): string {
        $clean = array_values(array_filter(array_map(fn($s) => trim(preg_replace('/\s+/', ' ', (string) $s)), $segments), fn($s) => $s !== ''));
        $result = '';
        foreach ($clean as $seg) {
          $candidate = $result === '' ? $seg : ($result . ' · ' . $seg);
          if (mb_strlen($candidate, 'UTF-8') <= $maxLen) {
            $result = $candidate;
          } elseif ($result === '') {
            $cut = mb_substr($seg, 0, $maxLen, 'UTF-8');
            $lastSpace = mb_strrpos($cut, ' ', 0, 'UTF-8');
            $result = ($lastSpace !== false && $lastSpace > 40) ? mb_substr($cut, 0, $lastSpace, 'UTF-8') : $cut;
          }
        }
        return $result !== '' ? $result : ('Inmueble ' . ($this->code ?: ''));
      };

      // 1. PERSUASIVO COMERCIAL (equilibrio perfecto entre emoción, ubicación, specs y beneficios)
      $persuasiveCore = trim(implode(' ', array_filter([
        $hookEmotion,
        $adjMain,
        $catWithTag,
        $opPhrase,
        $locationPhrase,
      ])));
      $persuasive = $fitTitle([
        $persuasiveCore,
        trim(implode(' ', array_filter([$specsCompact, $attrHighlight]))),
        $topTwoPerks,
      ]);

      // 2. PREMIUM / EXCLUSIVO (aspiracional, destaca arquitectura, complejo y amenidades)
      $premAdj = ($this->exclusive ?? 'No') === 'Si'
        ? ($isFem ? 'Exclusiva' : 'Exclusivo')
        : ($isBrandNew ? ($isFem ? 'Sofisticada' : 'Sofisticado') : 'Espectacular');
      $premCore = trim(implode(' ', array_filter([
        $premAdj,
        $catWithTag,
        $attrHighlight,
        $opPhrase,
        $locationPhrase,
      ])));
      $premTail = array_filter([
        $specsCompact,
        $stratumName !== '' ? ('Estrato ' . $stratumName) : '',
        $topOnePerk,
      ]);
      $premium = $fitTitle(array_merge([$premCore], $premTail));

      // 3. OPORTUNIDAD / URGENCIA (conversión directa: destaca precio/rebaja, modalidad dual o entrega inmediata)
      $oppPrefix = $isDiscounted
        ? '¡Precio Rebajado!'
        : ($mode === 'both'
          ? '¡Disponible en Venta y Arriendo!'
          : (($this->immediate_delivery ?? 'No') === 'Si'
            ? '¡Entrega Inmediata!'
            : (($this->negotiable ?? 'No') === 'Si' ? '¡Negociable!' : '¡Oportunidad Única!')));
      $oppCore = trim(implode(' ', array_filter([
        $oppPrefix,
        $catWithTag,
        $mode === 'both' ? '' : $opPhrase,
        $locationPhrase,
      ])));
      $opportunity = $fitTitle([
        $oppCore,
        $specsCompact,
        $topTwoPerks ?: $attrHighlight,
      ]);

      // 4. SEO / DIRECTO (claridad máxima para Google, portales y búsquedas rápidas)
      $seoCore = trim(implode(' ', array_filter([
        $opLead . ':',
        $catWithTag,
        $locationPhrase,
      ])));
      $seo = $fitTitle([
        $seoCore,
        trim(implode(' ', array_filter([$specsCompact, $attrHighlight]))),
        $topTwoPerks,
      ]);

      return [
        'persuasive' => $persuasive,
        'premium' => $premium,
        'opportunity' => $opportunity,
        'seo' => $seo,
      ];
    }

    public function buildPersuasiveTitle(?string $style = 'persuasive'): string
    {
      $variants = $this->buildPersuasiveTitleVariants();
      $key = is_string($style) && isset($variants[$style]) ? $style : 'persuasive';
      return $variants[$key];
    }

    public function scopeForRental($query)
    {
      return $query->whereIn($this->getTable() . '.status_id', self::rentalStatusIds());
    }

    public function scopeForSale($query)
    {
      return $query->whereIn($this->getTable() . '.status_id', self::saleStatusIds());
    }

    public function scopeForDual($query)
    {
      $dual = self::dualStatusIds();
      if (empty($dual)) {
        return $query->whereRaw('1 = 0');
      }
      return $query->whereIn($this->getTable() . '.status_id', $dual);
    }

    /**
     * Filtro inteligente por status_id:
     * - Si el usuario filtra "Arriendo" (rental), incluye también "Vendo y Arriendo".
     * - Si filtra "Venta" (sale), incluye también "Vendo y Arriendo".
     * - Si filtra explícitamente "Vendo y Arriendo" (both) u otro estado, filtra ese ID exacto.
     */
    public function scopeMatchingStatusFilter($query, $statusId)
    {
      if (!is_numeric($statusId) || (int) $statusId <= 0) {
        return $query;
      }
      $intId = (int) $statusId;
      $mode = Status::classifyById($intId);
      if ($mode === 'rental') {
        return $query->whereIn($this->getTable() . '.status_id', self::rentalStatusIds());
      }
      if ($mode === 'sale') {
        return $query->whereIn($this->getTable() . '.status_id', self::saleStatusIds());
      }
      return $query->where($this->getTable() . '.status_id', $intId);
    }

    /**
     * Verifica y crea automáticamente en `properties` las columnas comerciales/convivencia faltantes
     * si aún no se ejecutó `php artisan migrate` en el servidor (idempotente y con caché por petición).
     */
    public static function ensureExtendedCommercialColumnsExist(bool $forceRecheck = false): bool
    {
      if (self::$extendedColumnsEnsured && !$forceRecheck) {
        return true;
      }

      if (!Schema::hasTable('properties')) {
        return false;
      }

      try {
        $missingCommercial = [];
        foreach (self::extendedCommercialColumns() as $col) {
          if (!Schema::hasColumn('properties', $col)) {
            $missingCommercial[] = $col;
          }
        }

        $missingPeople = [];
        foreach (self::extendedPeopleColumns() as $col) {
          if (!Schema::hasColumn('properties', $col)) {
            $missingPeople[] = $col;
          }
        }

        if (!empty($missingCommercial) || !empty($missingPeople)) {
          Schema::table('properties', function (Blueprint $table) use ($missingCommercial, $missingPeople) {
            foreach ($missingCommercial as $col) {
              $table->string($col, 10)->default('No')->nullable();
            }
            foreach ($missingPeople as $col) {
              $table->text($col)->nullable();
            }
          });
        }

        self::$extendedColumnsEnsured = true;
        return true;
      } catch (\Throwable $e) {
        Log::warning('No se pudieron crear automáticamente columnas extendidas en properties: ' . $e->getMessage());
        return false;
      }
    }

    /**
     * Elimina de un arreglo las columnas extendidas que aún no existan en BD (solo si ALTER fallara).
     */
    public static function stripMissingExtendedColumns(array $payload): array
    {
      self::ensureExtendedCommercialColumnsExist();

      foreach (array_merge(self::extendedCommercialColumns(), self::extendedPeopleColumns()) as $col) {
        if (array_key_exists($col, $payload) && !Schema::hasColumn('properties', $col)) {
          unset($payload[$col]);
        }
      }
      return $payload;
    }

    public static function nextUniqueCode(): string
    {
      $maxId = (int) self::withTrashed()->max('id');
      $candidateNum = $maxId + 1;

      // Revisar también el código numérico más alto existente para evitar colisiones
      $latestCodes = self::withTrashed()
        ->whereNotNull('code')
        ->orderBy('id', 'desc')
        ->limit(50)
        ->pluck('code');

      foreach ($latestCodes as $code) {
        $trimmed = trim((string) $code);
        if (ctype_digit($trimmed) && (int) $trimmed >= $candidateNum) {
          $candidateNum = (int) $trimmed + 1;
        }
      }

      $code = str_pad((string) $candidateNum, 5, '0', STR_PAD_LEFT);
      while (self::withTrashed()->where('code', $code)->exists()) {
        $candidateNum++;
        $code = str_pad((string) $candidateNum, 5, '0', STR_PAD_LEFT);
      }

      return $code;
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
        $rawTitle = $request->input('title') ?: ('inmueble-' . trim((string) $request->input('code')));
        $slug = Str::slug($rawTitle, '-');

        $internal_attributes = $request->input('internal_attributes', []);
        $external_attributes = $request->input('external_attributes', []);
        $industry_attributes = $request->input('industry_attributes', []);
        $entities = $request->input('entities', []);

        $payload = $request->except([
            '_token', '_method', 'auto_title_style', '_people_multi_submitted',
            '_public_services_submitted', 'public_services',
            'photos', 'documents', 'plans', 'videos', 'audios',
            'main_photo', 'main_document', 'main_plan', 'main_video', 'main_audio',
            'order', 'remove_documents', 'remove_plans', 'remove_videos', 'remove_audios',
        ]);

        // Garantizar valores por defecto seguros para columnas numéricas, precios (NOT NULL en MySQL) o enum
        foreach ([
            'sale_price', 'sale_price_old', 'sale_price_range',
            'rental_price', 'rental_price_old', 'rental_price_range',
            'administration_price', 'swap_price',
        ] as $moneyCol) {
            if (!isset($payload[$moneyCol]) || $payload[$moneyCol] === null || $payload[$moneyCol] === '') {
                $payload[$moneyCol] = 0;
            }
        }
        $payload['code'] = trim((string) ($payload['code'] ?? self::nextUniqueCode()));
        $payload['slug'] = $slug ?: ('inmueble-' . $payload['code']);
        $payload['title'] = $payload['title'] ?? ('Inmueble ' . $payload['code']);
        $payload['subtitle'] = $payload['subtitle'] ?? 'Agente Inmobiliario';
        $payload['area'] = (!isset($payload['area']) || $payload['area'] === null || $payload['area'] === '') ? (int) ($payload['total_area'] ?? 0) : $payload['area'];
        $payload['built_area'] = (!isset($payload['built_area']) || $payload['built_area'] === null || $payload['built_area'] === '') ? 0 : $payload['built_area'];
        $payload['total_area'] = (!isset($payload['total_area']) || $payload['total_area'] === null || $payload['total_area'] === '') ? 0 : $payload['total_area'];
        $payload['bedrooms'] = (!isset($payload['bedrooms']) || $payload['bedrooms'] === null || $payload['bedrooms'] === '') ? 0 : $payload['bedrooms'];
        $payload['bathrooms'] = (!isset($payload['bathrooms']) || $payload['bathrooms'] === null || $payload['bathrooms'] === '') ? 0 : $payload['bathrooms'];
        $payload['garages'] = (!isset($payload['garages']) || $payload['garages'] === null || $payload['garages'] === '') ? 0 : $payload['garages'];
        $payload['floors'] = (!isset($payload['floors']) || $payload['floors'] === null || $payload['floors'] === '') ? 0 : $payload['floors'];
        $payload['admin_included'] = $payload['admin_included'] ?? 'No';
        $payload['active'] = $payload['active'] ?? 'Si';
        $payload['title_flag'] = $payload['title_flag'] ?? 'No';
        $payload['internal_attributes'] = !empty($internal_attributes) ? array_values($internal_attributes) : null;
        $payload['external_attributes'] = !empty($external_attributes) ? array_values($external_attributes) : null;
        $payload['industry_attributes'] = !empty($industry_attributes) ? array_values($industry_attributes) : null;
        $payload['entities'] = !empty($entities) ? array_values($entities) : null;

        self::ensureExtendedCommercialColumnsExist();

        foreach (self::extendedCommercialColumns() as $col) {
            if (Schema::hasColumn('properties', $col)) {
                $payload[$col] = ($payload[$col] ?? 'No') === 'Si' ? 'Si' : 'No';
            } else {
                unset($payload[$col]);
            }
        }

        foreach (self::extendedPeopleMap() as $role => $cols) {
            $arrCol = $cols['array'];
            $scalarCol = $cols['scalar'];
            $rawList = $request->input($arrCol);
            $cleanIds = [];
            if (is_array($rawList)) {
                foreach ($rawList as $v) {
                    if (is_numeric($v) && (int) $v > 0) {
                        $cleanIds[] = (int) $v;
                    }
                }
            } elseif (!empty($payload[$scalarCol]) && is_numeric($payload[$scalarCol])) {
                $cleanIds[] = (int) $payload[$scalarCol];
            }
            $cleanIds = array_values(array_unique($cleanIds));
            $payload[$scalarCol] = $cleanIds[0] ?? null;
            if (Schema::hasColumn('properties', $arrCol)) {
                $payload[$arrCol] = !empty($cleanIds) ? $cleanIds : null;
            } else {
                unset($payload[$arrCol]);
            }
        }

        return self::create($payload);
    }

    public function my_update($request)
    {
        $rawTitle = $request->input('title') ?: $this->title ?: ('inmueble-' . trim((string) $request->input('code', $this->code)));
        $slug = Str::slug($rawTitle, '-');

        $internal_attributes = $request->input('internal_attributes', []);
        $external_attributes = $request->input('external_attributes', []);
        $industry_attributes = $request->input('industry_attributes', []);
        $entities = $request->input('entities', []);

        $attributes = $request->except([
            '_token', '_method', 'auto_title_style', '_people_multi_submitted',
            '_public_services_submitted', 'public_services',
            'order',
            'photos',
            'main_photo',
            'documents',
            'plans',
            'videos',
            'audios',
            'main_document',
            'main_plan',
            'main_video',
            'main_audio',
            'remove_documents', 'remove_plans', 'remove_videos', 'remove_audios',
        ]);

        $attributes['slug'] = $slug ?: $this->slug;
        $attributes['internal_attributes'] = !empty($internal_attributes) ? array_values($internal_attributes) : null;
        $attributes['external_attributes'] = !empty($external_attributes) ? array_values($external_attributes) : null;
        $attributes['industry_attributes'] = !empty($industry_attributes) ? array_values($industry_attributes) : null;
        $attributes['entities'] = !empty($entities) ? array_values($entities) : null;

        if ($request->has('_people_multi_submitted')) {
            foreach (self::extendedPeopleMap() as $role => $cols) {
                $arrCol = $cols['array'];
                $scalarCol = $cols['scalar'];
                $rawList = $request->input($arrCol, []);
                $cleanIds = [];
                if (is_array($rawList)) {
                    foreach ($rawList as $v) {
                        if (is_numeric($v) && (int) $v > 0) {
                            $cleanIds[] = (int) $v;
                        }
                    }
                }
                $cleanIds = array_values(array_unique($cleanIds));
                $attributes[$scalarCol] = $cleanIds[0] ?? null;
                $attributes[$arrCol] = !empty($cleanIds) ? $cleanIds : null;
            }
        }

        $attributes = self::stripMissingExtendedColumns($attributes);

        $this->fill($attributes);
        return $this->save();
    }

    // VALIDACION

    // RECUPERACION DE INFORMACION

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


    public function getRouteKey()
    {
        return !empty($this->slug) ? $this->slug : $this->getKey();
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

    protected function formatMoneyValue($value): string
    {
        if ($value !== null && $value !== '' && is_numeric($value)) {
            return number_format((float) $value, 0, ',', '.');
        }
        return 'Indefinido';
    }

    public function money_sale_price()
    {
        return $this->formatMoneyValue($this->sale_price);
    }

    public function money_sale_price_old()
    {
        return $this->formatMoneyValue($this->sale_price_old);
    }

    public function money_sale_price_range()
    {
        return $this->formatMoneyValue($this->sale_price_range);
    }

    public function money_rental_price()
    {
        return $this->formatMoneyValue($this->rental_price);
    }

    public function money_rental_price_old()
    {
        return $this->formatMoneyValue($this->rental_price_old);
    }

    public function money_rental_price_range()
    {
        return $this->formatMoneyValue($this->rental_price_range);
    }

    public function money_administration_price()
    {
        return $this->formatMoneyValue($this->administration_price);
    }

    public function money_swap_price()
    {
        return $this->formatMoneyValue($this->swap_price);
    }

    public function antiquity()
    {
        $val = $this->attributes['antiquity'] ?? null;
        if ($val !== null && $val !== '' && is_numeric($val)) {
            $built = max(0, (int) date('Y') - (int) $val);
            if ($built === 0) {
                return 'Estrenar (menos de 1 año)';
            }
            return ($built > 1) ? $built . ' Años' : $built . ' Año';
        }
        return 'Indefinido';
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
