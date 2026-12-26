<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Position extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'positions';

    protected $primaryKey = 'id';

    protected $dates = ['deleted_at'];

    protected static bool $schemaChecked = false;
    protected static ?array $cachedColumns = null;

    protected $fillable = [
        'name',
        'slug',
        'area',
        'hierarchy_order',
        'description',
        'active',
    ];

    /**
     * Garantiza de forma idempotente que la tabla `positions` en producción tenga
     * las columnas `active`, `slug`, `area`, `hierarchy_order` y `description` como LONGTEXT,
     * evitando errores SQLSTATE 1054 / 1406 / 1364.
     */
    public static function ensureSchemaReady(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            if (!Schema::hasTable('positions')) {
                Schema::create('positions', function (Blueprint $table) {
                    $table->id();
                    $table->string('name', 255);
                    $table->string('slug', 255)->nullable();
                    $table->string('area', 120)->nullable()->default('General');
                    $table->integer('hierarchy_order')->default(50);
                    $table->longText('description')->nullable();
                    $table->string('active', 10)->default('Si');
                    $table->timestamps();
                    $table->softDeletes();
                });
                self::$cachedColumns = null;
                return;
            }

            $cols = Schema::getColumnListing('positions');

            if (!in_array('slug', $cols, true)) {
                Schema::table('positions', function (Blueprint $table) {
                    $table->string('slug', 255)->nullable()->after('name');
                });
            }
            if (!in_array('area', $cols, true)) {
                Schema::table('positions', function (Blueprint $table) {
                    $table->string('area', 120)->nullable()->default('Comercial e Inmobiliaria');
                });
            }
            if (!in_array('hierarchy_order', $cols, true)) {
                Schema::table('positions', function (Blueprint $table) {
                    $table->integer('hierarchy_order')->default(50);
                });
            }
            if (!in_array('active', $cols, true)) {
                Schema::table('positions', function (Blueprint $table) {
                    $table->string('active', 10)->default('Si');
                });
            }

            if (DB::getDriverName() === 'mysql') {
                $descCol = DB::selectOne("SHOW COLUMNS FROM `positions` WHERE Field = 'description'");
                if ($descCol && isset($descCol->Type) && stripos((string) $descCol->Type, 'longtext') === false) {
                    DB::statement('ALTER TABLE `positions` MODIFY `description` LONGTEXT NULL');
                }
                $slugCol = DB::selectOne("SHOW COLUMNS FROM `positions` WHERE Field = 'slug'");
                if ($slugCol && strtoupper((string) ($slugCol->Null ?? '')) === 'NO') {
                    DB::statement('ALTER TABLE `positions` MODIFY `slug` VARCHAR(255) NULL');
                }
            }

            self::$cachedColumns = Schema::getColumnListing('positions');

            // Completar slugs vacíos existentes si la columna existe
            if (in_array('slug', self::$cachedColumns, true)) {
                $missing = DB::table('positions')->whereNull('slug')->orWhere('slug', '')->get(['id', 'name']);
                foreach ($missing as $row) {
                    $sl = self::generateUniqueSlug((string) $row->name, (int) $row->id);
                    DB::table('positions')->where('id', $row->id)->update(['slug' => $sl]);
                }
            }
        } catch (\Throwable $e) {
            // No bloquear el flujo si el usuario MySQL carece de privilegios ALTER
            try {
                self::$cachedColumns = Schema::getColumnListing('positions');
            } catch (\Throwable $e2) {
                self::$cachedColumns = ['id', 'name', 'description'];
            }
        }
    }

    public static function tableColumns(): array
    {
        self::ensureSchemaReady();
        if (self::$cachedColumns === null) {
            try {
                self::$cachedColumns = Schema::getColumnListing('positions');
            } catch (\Throwable $e) {
                self::$cachedColumns = ['id', 'name', 'description'];
            }
        }
        return self::$cachedColumns;
    }

    public static function hasColumnSafe(string $col): bool
    {
        return in_array($col, self::tableColumns(), true);
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug(trim($name)) ?: 'cargo';
        $slug = $base;
        $n = 2;
        if (!self::hasColumnSafe('slug')) {
            return $slug;
        }
        while (
            DB::table('positions')
                ->where('slug', $slug)
                ->when($ignoreId, function ($q) use ($ignoreId) {
                    $q->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = $base . '-' . $n;
            $n++;
        }
        return $slug;
    }

    public static function areaOptions(): array
    {
        return [
            'Gerencia y Dirección' => 'Gerencia y Dirección',
            'Comercial e Inmobiliaria' => 'Comercial e Inmobiliaria',
            'Avalúos Certificados R.A.A.' => 'Avalúos Certificados R.A.A.',
            'Jurídica y Contrataciones' => 'Jurídica y Contrataciones',
            'Propiedad Horizontal' => 'Propiedad Horizontal',
            'Administración y Finanzas' => 'Administración y Finanzas',
            'Marketing y Tecnología' => 'Marketing y Tecnología',
            'Atención al Cliente y Operaciones' => 'Atención al Cliente y Operaciones',
            'General' => 'General',
        ];
    }

    public static function suggestedTemplates(): array
    {
        return [
            ['name' => 'Gerente General', 'area' => 'Gerencia y Dirección', 'order' => 1, 'desc' => 'Dirección estratégica, representación legal y supervisión integral de Consulta Mis Inmuebles S.A.S.'],
            ['name' => 'Director Comercial', 'area' => 'Comercial e Inmobiliaria', 'order' => 5, 'desc' => 'Liderazgo del equipo de asesores, metas de colocación en venta y arriendo y alianzas estratégicas.'],
            ['name' => 'Agente Inmobiliario Superior (Senior)', 'area' => 'Comercial e Inmobiliaria', 'order' => 10, 'desc' => 'Captación, comercialización de inmuebles de alto valor, negociación avanzada y cierre de ventas y arriendos.'],
            ['name' => 'Agente Inmobiliario', 'area' => 'Comercial e Inmobiliaria', 'order' => 15, 'desc' => 'Atención a clientes, visitas guiadas a propiedades, captación de portafolio y seguimiento comercial.'],
            ['name' => 'Perito Avaluador Certificado R.A.A.', 'area' => 'Avalúos Certificados R.A.A.', 'order' => 20, 'desc' => 'Elaboración de avalúos comerciales urbanos y rurales con registro R.A.A. y sustento normativo vigente.'],
            ['name' => 'Abogado Inmobiliario', 'area' => 'Jurídica y Contrataciones', 'order' => 25, 'desc' => 'Estudio de títulos, redacción y revisión de contratos de compraventa, arrendamiento, corretaje y propiedad horizontal.'],
            ['name' => 'Administrador de Propiedad Horizontal', 'area' => 'Propiedad Horizontal', 'order' => 30, 'desc' => 'Gestión integral de copropiedades bajo la Ley 675 de 2001, presupuestos, asambleas y convivencia.'],
            ['name' => 'Coordinador Administrativo y Cartera', 'area' => 'Administración y Finanzas', 'order' => 35, 'desc' => 'Control de recaudos, pagos a propietarios, facturación, pólizas de arrendamiento y gestión documental.'],
            ['name' => 'Productor Audiovisual y Fotógrafo Inmobiliario', 'area' => 'Marketing y Tecnología', 'order' => 40, 'desc' => 'Fotografía profesional de inmuebles, recorridos 360°, videos promocionales y pauta digital.'],
        ];
    }

    // RELACIONES

    public function users()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    // ALMACENAMIENTO

    public function store($request)
    {
        self::ensureSchemaReady();
        $name = trim((string) $request->input('name'));

        $candidate = [
            'name' => $name,
            'slug' => self::generateUniqueSlug($name),
            'area' => trim((string) $request->input('area', 'Comercial e Inmobiliaria')) ?: 'Comercial e Inmobiliaria',
            'hierarchy_order' => is_numeric($request->input('hierarchy_order')) ? (int) $request->input('hierarchy_order') : 50,
            'description' => $request->input('description'),
            'active' => $request->input('active', 'Si') ?: 'Si',
        ];

        $safePayload = array_intersect_key($candidate, array_flip(self::tableColumns()));
        $created = self::create($safePayload);

        if ($request->has('users')) {
            $userIds = array_values(array_unique(array_filter(array_map('intval', (array) $request->input('users', [])))));
            $created->users()->sync($userIds);
        }

        alert('Éxito', 'Cargo creado con éxito', 'success');
        return $created;
    }

    public function my_update($request)
    {
        self::ensureSchemaReady();
        $name = trim((string) $request->input('name'));

        $candidate = [
            'name' => $name,
            'slug' => self::generateUniqueSlug($name, (int) $this->id),
            'area' => trim((string) $request->input('area', $this->area ?: 'Comercial e Inmobiliaria')) ?: 'Comercial e Inmobiliaria',
            'hierarchy_order' => is_numeric($request->input('hierarchy_order')) ? (int) $request->input('hierarchy_order') : ($this->hierarchy_order ?? 50),
            'description' => $request->input('description'),
            'active' => $request->input('active', $this->active ?: 'Si') ?: 'Si',
        ];

        $safePayload = array_intersect_key($candidate, array_flip(self::tableColumns()));
        $this->update($safePayload);

        if ($request->has('sync_users_flag')) {
            $userIds = array_values(array_unique(array_filter(array_map('intval', (array) $request->input('users', [])))));
            $this->users()->sync($userIds);
        }

        alert('Éxito', 'Cargo actualizado correctamente', 'success');
    }

    // VISTAS
    public function edit_view($view = null)
    {
        $auth = auth()->user();

        if (!is_null($view) && $view == 'frontoffice') {
            return 'theme.frontoffice.pages.position.edit';
        } elseif ($auth && $auth->has_any_role([
            config('app.administrador_role'),
            config('app.secretario_role'),
            config('app.agente_role'),
        ])) {
            return 'theme.backoffice.pages.position.edit';
        }
        return 'theme.frontoffice.pages.position.edit';
    }

    public function user_show($view = null)
    {
        $auth = auth()->user();

        if (!is_null($view) && $view == 'frontoffice') {
            return 'frontoffice.position.profile';
        } elseif ($auth && $auth->has_any_role([
            config('app.administrador_role'),
            config('app.secretario_role'),
            config('app.agente_role'),
        ])) {
            return 'backoffice.position.show';
        }
        return 'frontoffice.position.profile';
    }

    // FECHAS LEGIBLES

    public function createdData()
    {
        return self::formatSpanishDate($this->created_at);
    }

    public function updatedData()
    {
        return self::formatSpanishDate($this->updated_at);
    }

    public function deletedData()
    {
        return self::formatSpanishDate($this->deleted_at);
    }

    private static function formatSpanishDate($date): string
    {
        if (is_null($date)) {
            return 'Indefinido';
        }
        $months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
        $dt = Carbon::parse($date);
        return 'El día ' . $dt->format('d') . ' de ' . $months[$dt->format('n') - 1] . ' de ' . $dt->format('Y');
    }
}
