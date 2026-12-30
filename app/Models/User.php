<?php

namespace App\Models;

use App\Events\UserRegistered;
use App\Mail\AlertaUsuarioEliminado;
use App\Mail\AlertaUsuarioRegistrado;
use App\Mail\AlertaUsuarioRestaurado;
use App\Mail\NewUserRegistered;
use App\Mail\NuevoUsuarioRegistrado;
use App\Models\Attribute;
use App\Models\Company;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Entity;
use App\Models\Gender;
use App\Models\TypeDocument;
use App\Models\TypePeople;
use App\Models\Appointment;
use App\Models\Meta;
use App\Models\Property;
use App\Models\Offer;
use App\Models\Invoice;
use App\Models\InvoiceMeta;
use App\Models\Post;
use App\Models\Position;
use App\Models\Role;
use App\Models\Speciality;
use App\Models\Permission;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Cashier\Billable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, Billable;

    protected $table = 'users';

    protected $primaryKey = 'id';

    protected $dates = [
        'deleted_at',
        'dob',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'name',
        'last_name',
        'fullname',
        'slug',
        'dob',
        'code',
        'gender_id',
        'alive',
        'email',
        'email_two',
        'phone',
        'is_whatsapp',
        'phone_two',
        'is_whatsapp_two',
        'type_people_id',
        'type_document_id',
        'document',
        'currency_id',
        'bank_account_id',
        'country_id',
        'state_id',
        'city_id',
        'type_direction_id',
        'complement',
        'numeral',
        'stripe',
        'neighborhood_id',
        'additional',
        'fulladdress',
        'zipcode',
        'famous phrase',
        'description',
        'online',
        'active',
        'password',
        'photo',
        'barcode',
        'qrcode',
        'concept',
        'creator_id',
        'editor_id',
        'deleter_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // NOTIFICACIONES
/*
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new UserResetPassword($token));
    }
*/
    //RELACIONES
/*
    public function bankaccount()
    {
      return $this->belongsTo(Bank::class, 'bank_account_id', 'id');
    }
*/
    public function gender()
    {
      return $this->belongsTo(Gender::class, 'gender_id', 'id');
    }

    public function typedocument()
    {
      return $this->belongsTo(TypeDocument::class, 'type_document_id', 'id');
    }
/*
    public function typeaccountbank()
    {
      return $this->belongsTo(TypeAccountBank::class, 'type_account_bank_id', 'id');
    }
*/
    public function typepeople()
    {
      return $this->belongsTo(TypePeople::class, 'type_people_id', 'id');
    }
/*
    public function bankaccounts()
    {
      return $this->hasMany(BankAccount::class);
    }
*/
    public function bankAccounts()
    {
        return $this->hasMany(BankAccount::class, 'user_id', 'id');
    }

    public function defaultBankAccount()
    {
        return BankAccount::forOwner('user', (int) $this->id, $this)->first();
    }

    public function appointments()
    {
      return $this->hasMany(Appointment::class);
    }

    public function typedirection()
    {
        return $this->belongsTo(TypeDirection::class, 'type_direction_id', 'id');
    }

    public function entity()
    {
      return $this->belongsTo(Entity::class, 'entity_id', 'id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'country_code');
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id', 'state_code');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id', 'city_code');
    }

    public function neighborhood()
    {
      return $this->belongsTo(Neighborhood::class, 'neighborhood_id', 'id');
    }

    public function invoices()
    {
      return $this->hasMany(Invoice::class);
    }

    public function permissions()
    {
      return $this->belongsToMany(Permission::class)->withTimestamps();
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }

    public function positions()
    {
        return $this->belongsToMany(Position::class)->withTimestamps();
    }

    public function specialities()
    {
        return $this->belongsToMany(Speciality::class)->withTimestamps();
    }

    // NOTIFICACIONES VIA EMAIL
    protected static function boot()
    {
        parent::boot();
        static::created(function($user){
            try {
                if (config('mail.default') && config('mail.default') !== 'array') {
                    Mail::to('consultamisinmuebles@gmail.com')->send(new NuevoUsuarioRegistrado($user));
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('No se pudo enviar correo de nuevo usuario: ' . $e->getMessage());
            }
        });

        // Protección automática de autoridad: nunca eliminar ID #1 y delegar siempre registros a ID #1 si no se eligió otro delegatario
        static::deleting(function ($user) {
            $uid = (int) ($user->id ?? 0);
            if ($uid === \App\Services\UserAuthorityTransferService::DEFAULT_AUTHORITY_USER_ID) {
                return false;
            }
            if ($uid > 0 && !\App\Services\UserAuthorityTransferService::wasTransferredInRequest($uid)) {
                try {
                    \App\Services\UserAuthorityTransferService::transferUserAuthority(
                        $uid,
                        \App\Services\UserAuthorityTransferService::DEFAULT_AUTHORITY_USER_ID,
                        ['reason' => 'auto_on_delete']
                    );
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning('Auto authority transfer on delete user #' . $uid . ': ' . $e->getMessage());
                }
            }
        });
    }

    // ALMACENAMIENTO

    public static function generateUniqueSlug(string $baseName, ?int $ignoreId = null): string
    {
        $base = Str::slug(trim($baseName), '-');
        if ($base === '') {
            $base = 'usuario-' . time();
        }
        $slug = $base;
        $counter = 2;
        while (
            self::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId !== null, function ($q) use ($ignoreId) {
                    $q->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }
        return $slug;
    }

    // SANITIZACIÓN DINÁMICA CONTRA ESQUEMA REAL DE BD (PRODUCCIÓN / LEGACY)

    protected static $usersSchemaMetaCache = null;

    public static function usersSchemaMeta(): array
    {
        if (self::$usersSchemaMetaCache !== null) {
            return self::$usersSchemaMetaCache;
        }
        $meta = [];
        try {
            $cols = DB::select('SHOW COLUMNS FROM `users`');
            foreach ($cols as $col) {
                $field = (string) ($col->Field ?? '');
                $type = strtolower((string) ($col->Type ?? ''));
                $nullable = strtoupper((string) ($col->Null ?? 'YES')) === 'YES';
                $isNumeric = (bool) preg_match('/^(tinyint|smallint|mediumint|int|integer|bigint|decimal|numeric|float|double)/', $type);
                $isInt = (bool) preg_match('/^(tinyint|smallint|mediumint|int|integer|bigint)/', $type);
                $meta[$field] = [
                    'type' => $type,
                    'nullable' => $nullable,
                    'default' => $col->Default ?? null,
                    'extra' => strtolower((string) ($col->Extra ?? '')),
                    'is_numeric' => $isNumeric,
                    'is_int' => $isInt,
                ];
            }
        } catch (\Throwable $e) {
            $meta = [];
        }
        self::$usersSchemaMetaCache = $meta;
        return $meta;
    }

    public static function codeColumnIsNumeric(): bool
    {
        $meta = self::usersSchemaMeta();
        if (isset($meta['code'])) {
            return !empty($meta['code']['is_numeric']);
        }
        // Por seguridad ante esquema de producción legacy, asumir numérico si no se pudo leer
        return true;
    }

    public static function nextNumericCode(?int $ignoreUserId = null): int
    {
        $maxId = 0;
        $maxCode = 0;
        try {
            $maxId = (int) self::withTrashed()->max('id');
            $rawMax = DB::table('users')
                ->whereRaw('CAST(code AS UNSIGNED) < 2147483000')
                ->selectRaw('MAX(CAST(code AS UNSIGNED)) as max_code')
                ->value('max_code');
            $maxCode = (int) ($rawMax ?: 0);
        } catch (\Throwable $e) {
            $maxCode = $maxId;
        }

        $candidate = max($maxId, $maxCode, 0) + 1;
        if ($candidate >= 2147483000) {
            $candidate = max($maxId, 0) + 1;
        }

        try {
            while (
                self::withTrashed()
                    ->where('code', $candidate)
                    ->when($ignoreUserId !== null, function ($q) use ($ignoreUserId) {
                        $q->where('id', '!=', $ignoreUserId);
                    })
                    ->exists()
            ) {
                $candidate++;
            }
        } catch (\Throwable $e) {
        }

        return $candidate;
    }

    public static function suggestedNextCode(): string
    {
        if (self::codeColumnIsNumeric()) {
            return (string) self::nextNumericCode();
        }
        $nextSeq = ((int) self::withTrashed()->max('id')) + 1;
        return 'CMI-' . str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);
    }

    public static function sanitizeCodeForColumn($raw, ?int $ignoreUserId = null, bool $generateIfEmpty = true)
    {
        $trimmed = trim((string) ($raw ?? ''));

        if (self::codeColumnIsNumeric()) {
            $digits = preg_replace('/\D+/', '', $trimmed);
            if ($digits !== '') {
                $num = (int) ltrim($digits, '0');
                if ($num > 0 && $num <= 2147483647) {
                    $exists = false;
                    try {
                        $exists = self::withTrashed()
                            ->where('code', $num)
                            ->when($ignoreUserId !== null, function ($q) use ($ignoreUserId) {
                                $q->where('id', '!=', $ignoreUserId);
                            })
                            ->exists();
                    } catch (\Throwable $e) {
                    }
                    return $exists ? self::nextNumericCode($ignoreUserId) : $num;
                }
            }
            return $generateIfEmpty ? self::nextNumericCode($ignoreUserId) : null;
        }

        if ($trimmed === '') {
            return $generateIfEmpty ? self::suggestedNextCode() : null;
        }
        return Str::limit($trimmed, 50, '');
    }

    public static function sanitizePayloadForSchema(array $payload, ?int $ignoreUserId = null, bool $isCreate = false): array
    {
        $meta = self::usersSchemaMeta();

        if ($isCreate || array_key_exists('code', $payload)) {
            $payload['code'] = self::sanitizeCodeForColumn($payload['code'] ?? null, $ignoreUserId, $isCreate);
        }

        if (array_key_exists('online', $payload)) {
            $payload['online'] = (int) ($payload['online'] ?: 0);
        } elseif ($isCreate) {
            $payload['online'] = 0;
        }

        if (array_key_exists('dob', $payload) && (empty($payload['dob']) || $payload['dob'] === '0000-00-00')) {
            $payload['dob'] = null;
        }

        foreach (['email_two', 'phone_two', 'complement', 'numeral', 'stripe', 'additional', 'fulladdress', 'description', 'country_id', 'state_id', 'city_id'] as $optStr) {
            if (array_key_exists($optStr, $payload) && trim((string) $payload[$optStr]) === '') {
                $payload[$optStr] = null;
            }
        }

        foreach (['type_people_id', 'type_document_id', 'gender_id', 'currency_id', 'bank_account_id', 'neighborhood_id', 'type_direction_id'] as $optInt) {
            if (array_key_exists($optInt, $payload)) {
                $val = trim((string) ($payload[$optInt] ?? ''));
                $payload[$optInt] = ($val === '' || $val === '0') ? null : (int) $val;
            }
        }

        if (array_key_exists('zipcode', $payload)) {
            $zRaw = trim((string) ($payload['zipcode'] ?? ''));
            if ($zRaw === '') {
                $payload['zipcode'] = null;
            } elseif (!empty($meta['zipcode']['is_numeric'])) {
                $zDigits = preg_replace('/\D+/', '', $zRaw);
                $payload['zipcode'] = $zDigits !== '' ? (int) substr($zDigits, 0, 9) : null;
            } else {
                $payload['zipcode'] = $zRaw;
            }
        }

        if ($isCreate && empty($payload['alive'])) {
            $payload['alive'] = 'Si';
        }

        if (!empty($meta)) {
            // Eliminar cualquier clave inexistente en la tabla real
            foreach (array_keys($payload) as $k) {
                if (!isset($meta[$k])) {
                    unset($payload[$k]);
                }
            }
            // Proteger columnas NOT NULL sin default al insertar (evitando fechas/timestamps y claves foráneas)
            if ($isCreate) {
                $skipCols = ['id', 'created_at', 'updated_at', 'deleted_at', 'email_verified_at', 'dob'];
                foreach ($meta as $col => $info) {
                    if (in_array($col, $skipCols, true) || strpos($info['extra'], 'auto_increment') !== false) {
                        continue;
                    }
                    if (preg_match('/(date|time|year)/', $info['type'])) {
                        continue;
                    }
                    if (!$info['nullable'] && $info['default'] === null) {
                        if (!array_key_exists($col, $payload) || $payload[$col] === null) {
                            if ($col === 'creator_id' || $col === 'editor_id') {
                                $payload[$col] = Auth::id() ?: 1;
                            } elseif ($col === 'is_whatsapp') {
                                $payload[$col] = 'Si';
                            } elseif ($col === 'is_whatsapp_two') {
                                $payload[$col] = 'No';
                            } elseif ($col === 'alive' || $col === 'active') {
                                $payload[$col] = 'Si';
                            } elseif (substr($col, -3) === '_id') {
                                // No forzar 0 en columnas *_id con posible llave foránea
                                continue;
                            } elseif ($info['is_numeric']) {
                                $payload[$col] = 0;
                            } else {
                                $payload[$col] = '';
                            }
                        }
                    }
                }
            }
        }

        return $payload;
    }

    public function store($request)
    {
        $slug = self::generateUniqueSlug(trim($request->name . ' ' . $request->last_name));
        $payload = $request->except(['_token', 'password_confirmation', 'role', 'roles', 'positions', 'specialities', 'photo', 'bank_accounts', 'bank_accounts_default', 'bank_accounts_present']);
        $payload['slug'] = $slug;
        $payload['password'] = Hash::make($request->password);
        $payload['fullname'] = trim($request->name . ' ' . $request->last_name);
        $payload['active'] = $request->input('active', 'Si') ?: 'Si';
        if (empty($payload['creator_id']) && Auth::check()) {
            $payload['creator_id'] = Auth::id();
        }
        $payload = self::sanitizePayloadForSchema($payload, null, true);

        $user = self::create($payload);

        $roles = $request->input('roles', []);
        if (!is_array($roles)) {
            $roles = [$roles];
        }
        if ($request->filled('role')) {
            $roles[] = $request->input('role');
        }
        $roles = array_values(array_unique(array_filter($roles)));
        if (!empty($roles)) {
            $user->role_assignment(null, $roles);
        }

        if ($request->has('positions')) {
            $positions = array_values(array_filter((array) $request->input('positions', [])));
            $user->positions()->sync($positions);
        }
        if ($request->has('specialities')) {
            $specialities = array_values(array_filter((array) $request->input('specialities', [])));
            $user->specialities()->sync($specialities);
        }

        alert('Éxito', 'Usuario creado con éxito', 'success');
        return $user;
    }

    public function my_update($request)
    {
        $slug = self::generateUniqueSlug(trim($request->name . ' ' . $request->last_name), $this->id);
        $payload = $request->except(['_token', '_method', 'password', 'password_confirmation', 'role', 'roles', 'positions', 'specialities', 'photo', 'bank_accounts', 'bank_accounts_default', 'bank_accounts_present']);
        $payload['slug'] = $slug;
        $payload['fullname'] = trim($request->name . ' ' . $request->last_name);
        if ($request->filled('password')) {
            $payload['password'] = Hash::make($request->password);
        }
        if (Auth::check()) {
            $payload['editor_id'] = Auth::id();
        }
        $payload = self::sanitizePayloadForSchema($payload, (int) $this->id, false);

        $updated = $this->update($payload);

        if ($request->has('sync_positions_flag') || $request->has('positions')) {
            $positions = array_values(array_unique(array_filter(array_map('intval', (array) $request->input('positions', [])))));
            $this->positions()->sync($positions);
        }

        alert('Éxito', 'Usuario actualizado correctamente', 'success');
        return $updated;
    }

    public function show_phone()
    {
        if(!is_null($this->phone))
        {
            $long = trim($this->phone);
            $short = Str::limit($long, 0, '');
            $msj = $short;
        } else
        {
            $msj = 'Indefinido';
        }
        return $msj;
    }

    public function show_email()
    {
        if(!is_null($this->email))
        {
            $long = trim($this->email);
            $short = Str::limit($long, 6, '[...]');
            $msj = $short;
        } else
        {
            $msj = 'Indefinido';
        }
        return $msj;
    }

    public function role_assignment($request, array $roles = null)
    {
        $roles = is_null($roles) ? (array) optional($request)->input('roles', []) : $roles;
        $roles = array_values(array_unique(array_filter($roles)));
        $this->permission_mass_assignment($roles);
        $this->roles()->sync($roles);
        $this->unsetRelation('roles');
        $this->verify_permission_integrity($roles);
        $this->unsetRelation('permissions');
        alert('Éxito', 'Roles asignados correctamente', 'success');
    }

    public function position_assignment($request, array $positions = null)
    {
        $positions = is_null($positions) ? (array) optional($request)->input('positions', []) : $positions;
        $positions = array_values(array_unique(array_filter($positions)));
        $this->positions()->sync($positions);
        $this->unsetRelation('positions');
        alert('Éxito', 'Cargos asignados correctamente', 'success');
    }

    public function days_off()
    {
        $days_off = $this->disable_dates()->where('key', 'days_off')->first();
        if(!is_null($days_off)){
            return $days_off->value;
        }else{
            return null;
        }
    }

    public function hours()
    {
        $hours = $this->disable_times()->where('key', 'hours')->first();
        if(!is_null($hours)){
            return $hours->value;
        }else{
            return null;
        }
    }

    public function next_appointments($date, $date_format)
    {
      //
    }

    public function showRegistrationForm()
    {
      //
    }

  // VALIDACION

    public function is_real_super_admin(): bool
    {
        return \App\Services\AccessMatrixService::realUserIsSuperAdmin($this);
    }

    public function is_admin()
    {
        return \App\Services\AccessMatrixService::isFullAccess($this);
    }

    public function has_role($id)
    {
        $preview = \App\Services\AccessMatrixService::activePreviewRole($this);
        if ($preview !== null) {
            $needle = is_numeric($id)
                ? optional(\App\Models\Role::find((int) $id))->slug
                : (string) $id;
            $needleSlug = \Illuminate\Support\Str::slug((string) $needle, '-');
            if ($needleSlug === '') {
                return false;
            }
            if ($preview === $needleSlug) {
                return true;
            }
            return \App\Services\AccessMatrixService::canonicalRoleSlug($preview) === \App\Services\AccessMatrixService::canonicalRoleSlug($needleSlug);
        }

        foreach ($this->roles as $role) {
            if ($role->id == $id || $role->slug == $id) {
                return true;
            }
        }
        return false;
    }

    public function can_access_module(string $moduleKey, string $action = 'view'): bool
    {
        return \App\Services\AccessMatrixService::canPerformAction($this, $moduleKey, $action);
    }

    public function has_any_role(array $roles)
    {
      foreach($roles as $role)
      {
        if($this->has_role($role)) return true;
      }
      return false;
    }

    public function has_speciality($id)
    {
      foreach ($this->specialities as $speciality) {
        if($speciality->id == $id) return true;
      }
      return false;
    }

    public function has_position($id)
    {
      foreach ($this->positions as $position) {
        if($position->id == $id) return true;
      }
      return false;
    }

    public function has_permission($id)
    {
        foreach($this->permissions as $permission)
        {
            if($permission->id == $id || $permission->slug == $id) return true;
        }
        return false;
    }

  // RECUPERACION DE INFORMACION

  public function setNameAttribute($valor)
  {
      $this->attributes['name'] = ucfirst($valor);
  }

  public function setLastNameAttribute($valor)
  {
      $this->attributes['last_name'] = ucfirst($valor);
  }

  public function getNameAttribute($valor)
  {
      return ucfirst($valor);
  }

  public function setFullAddressAttribute($valor)
  {
      $this->attributes['fulladdress'] = ucfirst(ucwords($valor));
  }

  public function setEmailAttribute($valor)
  {
      $this->attributes['email'] = strtolower($valor);
  }

    public function list_roles()
    {
      $roles = $this->roles->pluck('name')->toArray();
      $string = implode(', ', $roles);
      return $string;
    }

    public function list_positions()
    {
      $positions = $this->positions->pluck('name')->toArray();
      $string = implode(', ', $positions);
      return $string;
    }

    public function list_specialities()
    {
      $specialities = $this->specialities->pluck('name')->toArray();
      $string = implode(', ', $specialities);
      return $string;
    }

    public function getFullNameAttribute()
    {
      $string = trim(ucfirst($this->name).' '.ucfirst($this->last_name));
       return $string;
    }

    public function phone()
    {
      if(!is_null($this->phone))
      {
        $phone = $this->phone;
        $call = array(" ", "-", "(", ")", "[", "]", ".", "{", "}", ",", "+57");
        $call = str_replace($call, "", trim($phone));
        $msj = $call;
      } else
      {
        $msj = 'Indefinido';
      }
      return $msj;
    }

    public function call()
    {
      if(!is_null($this->phone))
      {
        $call = $this->phone;
        $call2 = array(" ", "-", "(", ")", "[", "]", ".", "{", "}", ",", "+");
        $call2 = str_replace($call2, "", trim($call));
        $msj = $call2;
      } else
      {
        $msj = 'Indefinido';
      }
      return $msj;
    }

    public function happy()
    {
      if(!is_null($this->dob))
      {
        $happy = Carbon::parse($this->dob)->format('d-m-Y');

        $msj = $happy;
      } else
      {
        $msj = 'Indefinido';
      }
      return $msj;
    }

    public function age()
    {
      if(!is_null($this->dob))
      {
        $age = $this->dob->age;
        $years = ($age == 1) ? 'año' : 'años';
        $msj = $age.' '.$years;
      } else
      {
        $msj = 'indefinido';
      }
      return $msj;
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
            config('app.cliente_role'),
            config('app.referente_role'),
            config('app.propietario_role'),
            config('app.arrendatario_role'),
            config('app.deudor_role'),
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
            config('app.arrendatario_role'),
            config('app.deudor_role'),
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
            config('app.deudor_role'),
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

    public function visible_roles()
    {
        if ($this->has_role(config('app.administrador_role'))) {
            return Role::orderBy('name', 'ASC')->get();
        }
        if ($this->has_any_role([
            config('app.secretario_role'),
            config('app.agente_role'),
            config('app.referente_role'),
            config('app.propietario_role'),
            config('app.arrendatario_role'),
            config('app.deudor_role'),
            config('app.vendedor_role'),
            config('app.comprador_role'),
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
            config('app.visitante_role'),
        ])) {
            return Role::whereIn('slug', [
                config('app.propietario_role'),
                config('app.arrendatario_role'),
                config('app.deudor_role'),
                config('app.agente_role'),
                config('app.referente_role'),
            ])->orderBy('name', 'ASC')->get();
        }
        return collect();
    }

    public function visible_positions()
    {
        Position::ensureSchemaReady();
        $q = Position::query();
        if (Position::hasColumnSafe('active')) {
            $q->where(function ($sub) {
                $sub->where('active', 'Si')->orWhereNull('active');
            });
        }
        if (Position::hasColumnSafe('hierarchy_order')) {
            $q->orderBy('hierarchy_order', 'ASC');
        }
        return $q->orderBy('name', 'ASC')->get();
    }

    // OTRAS OPERACIONES

    public function verify_permission_integrity(array $roles)
    {
        $roleIds = array_map('intval', $roles);
        $permissions = $this->permissions()->with('role')->get();
        foreach ($permissions as $permission) {
            $permRoleId = (int) optional($permission->role)->id;
            if ($permRoleId > 0 && !in_array($permRoleId, $roleIds, true)) {
                $this->permissions()->detach($permission->id);
            }
        }
    }

    public function permission_mass_assignment(array $roles)
    {
        foreach ($roles as $roleId) {
            if (!$this->has_role($roleId)) {
                $roleObj = Role::with('permissions')->find($roleId);
                if ($roleObj && $roleObj->permissions->isNotEmpty()) {
                    $this->permissions()->syncWithoutDetaching($roleObj->permissions->pluck('id')->all());
                }
            }
        }
    }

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
            config('app.visitante_role'),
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
            config('app.visitante_role'),
        ]))
        {
        return 'theme.backoffice.pages.user.show';
        }
        else
        {
        return 'theme.frontoffice.pages.usuario.perfil';
        }
    }

    // RECUPERACIONES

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


    public function createdData()
    {
      if(!is_null($this->created_at))
      {
        $registered = $this->created_at;
        $months = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
        $created = Carbon::parse($registered);
        $month = $months[($created->format('n')) - 1];
        $published = $created->format('d').' de '.$month.' de '.$created->format('Y');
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
        $republished = $updated->format('d').' de '.$month.' de '.$updated->format('Y');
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
        $delpublished = $deleted->format('d').' de '.$month.' de '.$deleted->format('Y');
        $msj = $delpublished;
      } else
      {
        $msj = 'Indefinido';
      }
      return $msj;
    }
}
