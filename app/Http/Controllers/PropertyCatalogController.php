<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Country;
use App\Models\Entity;
use App\Models\ExternalAttribute;
use App\Models\IndustryAttribute;
use App\Models\InternalAttribute;
use App\Models\Neighborhood;
use App\Models\Property;
use App\Models\State;
use App\Models\TypeEntity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PropertyCatalogController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    /**
     * Verifica que el usuario autenticado tenga permisos para administrar catálogos desde el formulario de inmuebles.
     */
    protected function authorizeCatalogAction(string $permissionSlug = ''): void
    {
        $user = Auth::user();
        if (!$user) {
            abort(403, 'Debes iniciar sesión.');
        }

        if (
            $user->has_role(config('app.administrador_role'))
            || $user->can('create', Property::class)
            || ($permissionSlug !== '' && $user->has_permission($permissionSlug))
        ) {
            return;
        }

        abort(403, 'No tienes permisos para realizar esta acción.');
    }

    /**
     * Resuelve clase de modelo y columna JSON en properties según tipo de atributo.
     */
    protected function resolveAttributeMeta(string $type): array
    {
        $map = [
            'internal' => [
                'model' => InternalAttribute::class,
                'property_column' => 'internal_attributes',
                'label' => 'Atributo Interno',
                'perm_prefix' => 'internalattribute',
            ],
            'external' => [
                'model' => ExternalAttribute::class,
                'property_column' => 'external_attributes',
                'label' => 'Atributo Externo',
                'perm_prefix' => 'externalattribute',
            ],
            'industry' => [
                'model' => IndustryAttribute::class,
                'property_column' => 'industry_attributes',
                'label' => 'Atributo del Sector',
                'perm_prefix' => 'industryattribute',
            ],
        ];

        if (!isset($map[$type])) {
            abort(404, 'Tipo de atributo no válido.');
        }

        return $map[$type];
    }

    protected function formatAttribute($attr, string $type): array
    {
        return [
            'id' => (int) $attr->id,
            'name' => $attr->name,
            'slug' => $attr->slug,
            'active' => $attr->active ?: 'Si',
            'is_active' => ($attr->active === 'Si') && is_null($attr->deleted_at),
            'is_trashed' => !is_null($attr->deleted_at),
            'deleted_at' => $attr->deleted_at ? $attr->deleted_at->format('d/m/Y H:i') : null,
            'type' => $type,
        ];
    }

    protected function buildAttributePayload(string $type): array
    {
        $meta = $this->resolveAttributeMeta($type);
        $modelClass = $meta['model'];

        $all = $modelClass::withTrashed()->orderBy('name', 'ASC')->get();
        $items = [];
        $activeCount = 0;
        $inactiveCount = 0;
        $trashedCount = 0;

        foreach ($all as $attr) {
            if (!is_null($attr->deleted_at)) {
                $trashedCount++;
            } elseif ($attr->active === 'Si') {
                $activeCount++;
            } else {
                $inactiveCount++;
            }
            $items[] = $this->formatAttribute($attr, $type);
        }

        return [
            'type' => $type,
            'items' => $items,
            'counts' => [
                'total' => count($items),
                'active' => $activeCount,
                'inactive' => $inactiveCount,
                'trashed' => $trashedCount,
            ],
        ];
    }

    // ==================== CRUD INLINE DE ATRIBUTOS (INTERNOS / EXTERNOS / SECTOR) ====================

    public function listAttributes(string $type)
    {
        $meta = $this->resolveAttributeMeta($type);
        $this->authorizeCatalogAction('index-' . $meta['perm_prefix']);

        return response()->json(array_merge(['success' => true], $this->buildAttributePayload($type)));
    }

    public function storeAttribute(Request $request, string $type)
    {
        $meta = $this->resolveAttributeMeta($type);
        $this->authorizeCatalogAction('create-' . $meta['perm_prefix']);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'active' => 'nullable|in:Si,No',
        ], [
            'name.required' => 'El nombre del atributo es obligatorio.',
            'name.max' => 'El nombre no puede superar los 150 caracteres.',
        ]);

        $cleanName = trim($validated['name']);
        $slug = Str::slug($cleanName, '-');
        $active = $validated['active'] ?? 'Si';
        $modelClass = $meta['model'];

        // Verificar si ya existe (incluso en papelera) para evitar duplicados
        $existing = $modelClass::withTrashed()
            ->where(function ($q) use ($slug, $cleanName) {
                $q->where('slug', $slug)
                    ->orWhereRaw('LOWER(name) = ?', [mb_strtolower($cleanName, 'UTF-8')]);
            })
            ->first();

        if ($existing) {
            if ($existing->trashed()) {
                $existing->restore();
            }
            $existing->name = $cleanName;
            $existing->slug = $slug;
            $existing->active = $active;
            $existing->save();

            return response()->json([
                'success' => true,
                'restored_or_reused' => true,
                'item' => $this->formatAttribute($existing, $type),
                'catalog' => $this->buildAttributePayload($type),
                'message' => $meta['label'] . ' ya existía; fue activado y seleccionado correctamente.',
            ]);
        }

        $attr = $modelClass::create([
            'name' => $cleanName,
            'slug' => $slug,
            'active' => $active,
        ]);

        return response()->json([
            'success' => true,
            'restored_or_reused' => false,
            'item' => $this->formatAttribute($attr, $type),
            'catalog' => $this->buildAttributePayload($type),
            'message' => $meta['label'] . ' creado correctamente.',
        ], 201);
    }

    public function updateAttribute(Request $request, string $type, int $id)
    {
        $meta = $this->resolveAttributeMeta($type);
        $this->authorizeCatalogAction('update-' . $meta['perm_prefix']);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'active' => 'nullable|in:Si,No',
            'target_type' => 'nullable|in:internal,external,industry',
        ], [
            'name.required' => 'El nombre del atributo es obligatorio.',
        ]);

        $modelClass = $meta['model'];
        $attr = $modelClass::withTrashed()->findOrFail($id);

        $cleanName = trim($validated['name']);
        $slug = Str::slug($cleanName, '-');
        $active = $validated['active'] ?? ($attr->active ?: 'Si');
        $targetType = $validated['target_type'] ?? $type;

        // Si el usuario eligió MOVER el atributo a otra categoría (Internos <-> Externos <-> Sector)
        if ($targetType !== $type) {
            return $this->performAttributeMove($type, $targetType, $attr, $cleanName, $active);
        }

        // Evitar duplicar con otro registro distinto de la misma tabla
        $duplicate = $modelClass::withTrashed()
            ->where('id', '!=', $attr->id)
            ->where(function ($q) use ($slug, $cleanName) {
                $q->where('slug', $slug)
                    ->orWhereRaw('LOWER(name) = ?', [mb_strtolower($cleanName, 'UTF-8')]);
            })
            ->first();

        if ($duplicate) {
            return response()->json([
                'success' => false,
                'message' => 'Ya existe otro atributo con ese mismo nombre en ' . $meta['label'] . '.',
            ], 422);
        }

        $attr->name = $cleanName;
        $attr->slug = $slug;
        $attr->active = $active;
        if ($active === 'Si' && $attr->trashed()) {
            $attr->restore();
        }
        $attr->save();

        return response()->json([
            'success' => true,
            'moved' => false,
            'item' => $this->formatAttribute($attr, $type),
            'catalog' => $this->buildAttributePayload($type),
            'message' => $meta['label'] . ' actualizado correctamente.',
        ]);
    }

    /**
     * Mueve un atributo entre Internos, Externos y del Sector migrando también
     * las referencias en todos los inmuebles existentes para no perder información.
     */
    protected function performAttributeMove(string $fromType, string $toType, $sourceAttr, string $newName, string $newActive)
    {
        $fromMeta = $this->resolveAttributeMeta($fromType);
        $toMeta = $this->resolveAttributeMeta($toType);
        $toClass = $toMeta['model'];

        $slug = Str::slug($newName, '-');
        $oldId = (int) $sourceAttr->id;
        $migratedCount = 0;

        $targetAttr = DB::transaction(function () use ($fromMeta, $toMeta, $toClass, $sourceAttr, $newName, $slug, $newActive, $oldId, &$migratedCount) {
            // 1. Buscar o crear en tabla destino
            $dest = $toClass::withTrashed()
                ->where(function ($q) use ($slug, $newName) {
                    $q->where('slug', $slug)
                        ->orWhereRaw('LOWER(name) = ?', [mb_strtolower($newName, 'UTF-8')]);
                })
                ->first();

            if ($dest) {
                if ($dest->trashed()) {
                    $dest->restore();
                }
                $dest->name = $newName;
                $dest->slug = $slug;
                $dest->active = $newActive;
                $dest->save();
            } else {
                $dest = $toClass::create([
                    'name' => $newName,
                    'slug' => $slug,
                    'active' => $newActive,
                ]);
            }

            $newId = (int) $dest->id;
            $fromCol = $fromMeta['property_column'];
            $toCol = $toMeta['property_column'];

            // 2. Migrar referencias en la tabla properties (conservando selecciones históricas)
            Property::withTrashed()
                ->whereNotNull($fromCol)
                ->select(['id', $fromCol, $toCol])
                ->chunkById(200, function ($properties) use ($fromCol, $toCol, $oldId, $newId, &$migratedCount) {
                    foreach ($properties as $prop) {
                        $srcArr = is_array($prop->{$fromCol}) ? $prop->{$fromCol} : [];
                        $srcStr = array_map('strval', $srcArr);
                        if (!in_array((string) $oldId, $srcStr, true)) {
                            continue;
                        }

                        $remaining = array_values(array_filter($srcArr, function ($val) use ($oldId) {
                            return (string) $val !== (string) $oldId;
                        }));

                        $dstArr = is_array($prop->{$toCol}) ? $prop->{$toCol} : [];
                        $dstStr = array_map('strval', $dstArr);
                        if (!in_array((string) $newId, $dstStr, true)) {
                            $dstArr[] = (string) $newId;
                        }

                        $prop->{$fromCol} = empty($remaining) ? null : $remaining;
                        $prop->{$toCol} = array_values($dstArr);
                        $prop->save();
                        $migratedCount++;
                    }
                });

            // 3. Enviar a papelera el origen
            $sourceAttr->active = 'No';
            $sourceAttr->save();
            if (!$sourceAttr->trashed()) {
                $sourceAttr->delete();
            }

            return $dest;
        });

        return response()->json([
            'success' => true,
            'moved' => true,
            'from_type' => $fromType,
            'to_type' => $toType,
            'old_id' => $oldId,
            'new_id' => (int) $targetAttr->id,
            'migrated_properties' => $migratedCount,
            'item' => $this->formatAttribute($targetAttr, $toType),
            'source_catalog' => $this->buildAttributePayload($fromType),
            'target_catalog' => $this->buildAttributePayload($toType),
            'message' => "Atributo movido a {$toMeta['label']} correctamente" . ($migratedCount > 0 ? " ({$migratedCount} inmuebles actualizados)." : '.'),
        ]);
    }

    public function toggleAttributeActive(string $type, int $id)
    {
        $meta = $this->resolveAttributeMeta($type);
        $this->authorizeCatalogAction('update-' . $meta['perm_prefix']);

        $modelClass = $meta['model'];
        $attr = $modelClass::withTrashed()->findOrFail($id);

        if ($attr->trashed()) {
            $attr->restore();
            $attr->active = 'Si';
        } else {
            $attr->active = ($attr->active === 'Si') ? 'No' : 'Si';
        }
        $attr->save();

        return response()->json([
            'success' => true,
            'item' => $this->formatAttribute($attr, $type),
            'catalog' => $this->buildAttributePayload($type),
            'message' => $attr->active === 'Si'
                ? $meta['label'] . ' activado correctamente.'
                : $meta['label'] . ' desactivado correctamente.',
        ]);
    }

    public function destroyAttribute(string $type, int $id)
    {
        $meta = $this->resolveAttributeMeta($type);
        $this->authorizeCatalogAction('delete-' . $meta['perm_prefix']);

        $modelClass = $meta['model'];
        $attr = $modelClass::withTrashed()->findOrFail($id);

        $attr->active = 'No';
        $attr->save();
        if (!$attr->trashed()) {
            $attr->delete();
        }

        return response()->json([
            'success' => true,
            'item' => $this->formatAttribute($attr, $type),
            'catalog' => $this->buildAttributePayload($type),
            'message' => $meta['label'] . ' enviado a la papelera.',
        ]);
    }

    public function restoreAttribute(string $type, int $id)
    {
        $meta = $this->resolveAttributeMeta($type);
        $this->authorizeCatalogAction('restore-' . $meta['perm_prefix']);

        $modelClass = $meta['model'];
        $attr = $modelClass::withTrashed()->findOrFail($id);

        if ($attr->trashed()) {
            $attr->restore();
        }
        $attr->active = 'Si';
        $attr->save();

        return response()->json([
            'success' => true,
            'item' => $this->formatAttribute($attr, $type),
            'catalog' => $this->buildAttributePayload($type),
            'message' => $meta['label'] . ' restaurado y activado correctamente.',
        ]);
    }

    /**
     * Inserta atributos inmobiliarios sugeridos seleccionados por el usuario (sin duplicar).
     */
    public function seedSuggestedAttributes(Request $request)
    {
        $this->authorizeCatalogAction('create-internalattribute');

        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.type' => 'required|in:internal,external,industry',
            'items.*.name' => 'required|string|max:150',
        ]);

        $created = 0;
        $restored = 0;
        $touchedTypes = [];

        foreach ($validated['items'] as $row) {
            $type = $row['type'];
            $name = trim($row['name']);
            if ($name === '') {
                continue;
            }
            $slug = Str::slug($name, '-');
            $meta = $this->resolveAttributeMeta($type);
            $modelClass = $meta['model'];
            $touchedTypes[$type] = true;

            $existing = $modelClass::withTrashed()
                ->where(function ($q) use ($slug, $name) {
                    $q->where('slug', $slug)
                        ->orWhereRaw('LOWER(name) = ?', [mb_strtolower($name, 'UTF-8')]);
                })
                ->first();

            if ($existing) {
                if ($existing->trashed() || $existing->active !== 'Si') {
                    if ($existing->trashed()) {
                        $existing->restore();
                    }
                    $existing->active = 'Si';
                    $existing->save();
                    $restored++;
                }
            } else {
                $modelClass::create([
                    'name' => $name,
                    'slug' => $slug,
                    'active' => 'Si',
                ]);
                $created++;
            }
        }

        $catalogs = [];
        foreach (array_keys($touchedTypes) as $t) {
            $catalogs[$t] = $this->buildAttributePayload($t);
        }

        return response()->json([
            'success' => true,
            'created' => $created,
            'restored' => $restored,
            'catalogs' => $catalogs,
            'message' => "Se agregaron {$created} atributo(s) nuevo(s)" . ($restored > 0 ? " y se reactivaron {$restored}." : '.'),
        ]);
    }

    // ==================== ENTIDADES CERCANAS: CONSULTA PROFUNDA, GPS Y CRUD INLINE ====================

    protected function getEntityLongitude($entity): ?string
    {
        if (isset($entity->longitude) && $entity->longitude !== null && $entity->longitude !== '') {
            return (string) $entity->longitude;
        }
        if (isset($entity->length) && $entity->length !== null && $entity->length !== '') {
            return (string) $entity->length;
        }
        return null;
    }

    protected function parseCoordinate($value): ?float
    {
        if ($value === null) {
            return null;
        }
        $clean = str_replace(',', '.', trim((string) $value));
        if ($clean === '' || !is_numeric($clean)) {
            return null;
        }
        $num = (float) $clean;
        if (abs($num) > 180) {
            return null;
        }
        return $num;
    }

    /**
     * Distancia Haversine exacta en kilómetros.
     */
    protected function haversineKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(max(0.0, 1.0 - $a)));
        return $earthRadius * $c;
    }

    protected function formatDistance(?float $km): ?string
    {
        if ($km === null) {
            return null;
        }
        if ($km < 1.0) {
            return (int) round($km * 1000) . ' m';
        }
        return number_format($km, 2, ',', '.') . ' km';
    }

    protected function formatEntity(Entity $entity, ?float $distanceKm = null): array
    {
        $lng = $this->getEntityLongitude($entity);

        return [
            'id' => (int) $entity->id,
            'name' => $entity->name,
            'nit' => $entity->nit,
            'entity_code' => $entity->entity_code,
            'type_entity_id' => $entity->type_entity_id ? (int) $entity->type_entity_id : null,
            'type_entity_name' => optional($entity->type_entity)->name ?? 'General',
            'country_code' => $entity->country_code,
            'state_code' => $entity->state_code,
            'state_name' => optional($entity->state)->state_name,
            'city_code' => $entity->city_code,
            'city_name' => optional($entity->city)->city_name,
            'neighborhood_code' => $entity->neighborhood_code,
            'neighborhood_name' => optional($entity->neighborhood)->neighborhood_name,
            'type_direction_id' => $entity->type_direction_id ? (int) $entity->type_direction_id : null,
            'complement' => $entity->complement,
            'numeral' => $entity->numeral,
            'stripe' => $entity->stripe,
            'additional' => $entity->additional,
            'address' => $entity->address,
            'latitude' => $entity->latitude,
            'longitude' => $lng,
            'map_link' => $entity->map_link,
            'phone' => $entity->phone,
            'email' => $entity->email,
            'url' => $entity->url,
            'zipcode' => $entity->zipcode,
            'description' => $entity->description,
            'active' => $entity->active ?: 'Si',
            'is_active' => ($entity->active === 'Si' || $entity->active === null) && is_null($entity->deleted_at),
            'is_trashed' => !is_null($entity->deleted_at),
            'deleted_at' => $entity->deleted_at ? $entity->deleted_at->format('d/m/Y H:i') : null,
            'distance_km' => $distanceKm !== null ? round($distanceKm, 3) : null,
            'distance_label' => $this->formatDistance($distanceKm),
        ];
    }

    /**
     * Consulta profunda de entidades cercanas existentes según GPS (latitud/longitud + radio)
     * o según departamento y ciudad seleccionados, o catálogo completo.
     */
    public function queryEntities(Request $request)
    {
        $this->authorizeCatalogAction('index-entity');

        $mode = $request->input('mode', 'auto'); // auto | nearby | city | state | all
        $stateCode = trim((string) $request->input('state_code', ''));
        $cityCode = trim((string) $request->input('city_code', ''));
        $typeEntityId = $request->input('type_entity_id');
        $search = trim((string) $request->input('search', ''));
        $includeInactive = filter_var($request->input('include_inactive', false), FILTER_VALIDATE_BOOLEAN);
        $radiusKm = max(0.2, min(100.0, (float) $request->input('radius_km', 5)));
        $selectedIds = array_map('intval', (array) $request->input('selected_ids', []));

        $propLat = $this->parseCoordinate($request->input('latitude'));
        $propLng = $this->parseCoordinate($request->input('longitude'));
        $hasGps = ($propLat !== null && $propLng !== null && abs($propLat) <= 90);

        // Resolver modo automático de forma inteligente
        if ($mode === 'auto') {
            if ($hasGps) {
                $mode = 'nearby';
            } elseif ($cityCode !== '') {
                $mode = 'city';
            } elseif ($stateCode !== '') {
                $mode = 'state';
            } else {
                $mode = 'all';
            }
        }

        // Estadísticas globales para las etiquetas del bloque
        $statsBase = Entity::withTrashed();
        if ($cityCode !== '' && ($mode === 'city' || $mode === 'nearby')) {
            $statsBase->where('city_code', $cityCode);
        } elseif ($stateCode !== '' && $mode === 'state') {
            $statsBase->where('state_code', $stateCode);
        }

        $allForCounts = (clone $statsBase)->get(['id', 'active', 'deleted_at']);
        $counts = [
            'active' => $allForCounts->filter(fn($e) => is_null($e->deleted_at) && ($e->active === 'Si' || $e->active === null))->count(),
            'inactive' => $allForCounts->filter(fn($e) => is_null($e->deleted_at) && $e->active === 'No')->count(),
            'trashed' => $allForCounts->filter(fn($e) => !is_null($e->deleted_at))->count(),
            'total_global' => Entity::withTrashed()->count(),
        ];

        $query = Entity::withTrashed()->with(['type_entity', 'city', 'state', 'neighborhood']);

        if (!$includeInactive) {
            $query->where(function ($q) use ($selectedIds) {
                $q->where(function ($activeQ) {
                    $activeQ->whereNull('deleted_at')
                        ->where(function ($a) {
                            $a->where('active', 'Si')->orWhereNull('active');
                        });
                });
                if (!empty($selectedIds)) {
                    $q->orWhereIn('id', $selectedIds);
                }
            });
        }

        if (!empty($typeEntityId)) {
            $query->where('type_entity_id', (int) $typeEntityId);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('address', 'LIKE', "%{$search}%")
                    ->orWhere('nit', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        // Aplicar alcance geográfico (preservando siempre los ya seleccionados)
        if ($mode === 'city' && $cityCode !== '') {
            $query->where(function ($q) use ($cityCode, $selectedIds) {
                $q->where('city_code', $cityCode);
                if (!empty($selectedIds)) {
                    $q->orWhereIn('id', $selectedIds);
                }
            });
        } elseif ($mode === 'state' && $stateCode !== '') {
            $query->where(function ($q) use ($stateCode, $selectedIds) {
                $q->where('state_code', $stateCode);
                if (!empty($selectedIds)) {
                    $q->orWhereIn('id', $selectedIds);
                }
            });
        } elseif ($mode === 'nearby' && !$hasGps && $cityCode !== '') {
            // Fallback a ciudad si eligieron nearby pero aún no ingresan coordenadas
            $query->where(function ($q) use ($cityCode, $selectedIds) {
                $q->where('city_code', $cityCode);
                if (!empty($selectedIds)) {
                    $q->orWhereIn('id', $selectedIds);
                }
            });
        }

        $rawEntities = $query->orderBy('name', 'ASC')->get();
        $results = [];

        foreach ($rawEntities as $ent) {
            $isSelected = in_array((int) $ent->id, $selectedIds, true);
            $entLat = $this->parseCoordinate($ent->latitude);
            $entLng = $this->parseCoordinate($this->getEntityLongitude($ent));

            $distanceKm = null;
            if ($hasGps && $entLat !== null && $entLng !== null && abs($entLat) <= 90) {
                $distanceKm = $this->haversineKm($propLat, $propLng, $entLat, $entLng);
            }

            if ($mode === 'nearby' && $hasGps && !$isSelected) {
                if ($distanceKm !== null) {
                    if ($distanceKm > $radiusKm) {
                        continue;
                    }
                } else {
                    // Sin coordenadas: mostrar solo si pertenece a la misma ciudad seleccionada
                    if ($cityCode !== '' && $ent->city_code !== $cityCode) {
                        continue;
                    }
                    if ($cityCode === '' && $stateCode !== '' && $ent->state_code !== $stateCode) {
                        continue;
                    }
                }
            }

            $results[] = $this->formatEntity($ent, $distanceKm);
        }

        // Ordenar: primero las que tienen distancia GPS más cercana, luego las sin GPS alfabéticamente
        usort($results, function ($a, $b) {
            $da = $a['distance_km'];
            $db = $b['distance_km'];
            if ($da !== null && $db !== null) {
                return $da <=> $db;
            }
            if ($da !== null) {
                return -1;
            }
            if ($db !== null) {
                return 1;
            }
            return strcasecmp($a['name'] ?? '', $b['name'] ?? '');
        });

        return response()->json([
            'success' => true,
            'mode' => $mode,
            'has_gps' => $hasGps,
            'radius_km' => $radiusKm,
            'counts' => $counts,
            'items' => $results,
        ]);
    }

    /**
     * Descubre entidades NUEVAS (por crear) en la zona usando OpenStreetMap (Overpass + Nominatim)
     * según latitud/longitud del inmueble o geocodificando departamento y ciudad seleccionados.
     */
    public function discoverNearbyEntities(Request $request)
    {
        $this->authorizeCatalogAction('create-entity');

        $lat = $this->parseCoordinate($request->input('latitude'));
        $lng = $this->parseCoordinate($request->input('longitude'));
        $radiusKm = max(0.3, min(10.0, (float) $request->input('radius_km', 2.0)));
        $category = $request->input('category', 'all');
        $stateCode = trim((string) $request->input('state_code', ''));
        $cityCode = trim((string) $request->input('city_code', ''));
        $countryCode = trim((string) $request->input('country_code', ''));

        $coordsSource = 'gps';

        // 1. Si no hay lat/lng directos, intentar geocodificar por Ciudad + Departamento + País
        if ($lat === null || $lng === null || abs($lat) > 90) {
            $cityName = $cityCode !== '' ? optional(City::where('city_code', $cityCode)->first())->city_name : null;
            $stateName = $stateCode !== '' ? optional(State::where('state_code', $stateCode)->first())->state_name : null;
            $countryName = $countryCode !== '' ? optional(Country::where('country_code', $countryCode)->first())->country_name : 'Colombia';

            $geoQuery = trim(implode(', ', array_filter([$cityName, $stateName, $countryName])));
            if ($geoQuery === '') {
                return response()->json([
                    'success' => false,
                    'message' => 'Ingresa Latitud/Longitud o selecciona al menos el Departamento y la Ciudad del inmueble para buscar entidades en el mapa.',
                ], 422);
            }

            try {
                $nomResp = Http::timeout(10)
                    ->withHeaders(['User-Agent' => 'ConsultaMisInmuebles/1.0 (admin@consultamisinmuebles.com)'])
                    ->get('https://nominatim.openstreetmap.org/search', [
                        'q' => $geoQuery,
                        'format' => 'json',
                        'limit' => 1,
                    ]);

                if ($nomResp->successful()) {
                    $first = $nomResp->json()[0] ?? null;
                    if ($first && isset($first['lat'], $first['lon'])) {
                        $lat = (float) $first['lat'];
                        $lng = (float) $first['lon'];
                        $coordsSource = 'city_geocode';
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('Nominatim geocode error: ' . $e->getMessage());
            }

            if ($lat === null || $lng === null) {
                return response()->json([
                    'success' => true,
                    'external_unavailable' => true,
                    'items' => [],
                    'message' => 'No se pudieron obtener coordenadas automáticas para "' . $geoQuery . '". Ingresa Latitud y Longitud o crea la entidad manualmente.',
                ]);
            }
        }

        // 2. Construir consulta Overpass según categoría solicitada
        $radiusMeters = (int) round($radiusKm * 1000);
        $filters = $this->buildOverpassFilters($category, $radiusMeters, $lat, $lng);
        $overpassQuery = "[out:json][timeout:14];(\n" . implode("\n", $filters) . "\n);out center 80;";

        $elements = null;
        $endpoints = [
            'https://overpass-api.de/api/interpreter',
            'https://overpass.kumi.systems/api/interpreter',
        ];

        foreach ($endpoints as $endpoint) {
            try {
                $resp = Http::timeout(14)
                    ->asForm()
                    ->withHeaders(['User-Agent' => 'ConsultaMisInmuebles/1.0 (admin@consultamisinmuebles.com)'])
                    ->post($endpoint, ['data' => $overpassQuery]);

                if ($resp->successful() && is_array($resp->json('elements'))) {
                    $elements = $resp->json('elements');
                    break;
                }
            } catch (\Throwable $e) {
                Log::warning("Overpass error ({$endpoint}): " . $e->getMessage());
            }
        }

        if ($elements === null) {
            return response()->json([
                'success' => true,
                'external_unavailable' => true,
                'center' => ['latitude' => $lat, 'longitude' => $lng, 'source' => $coordsSource],
                'items' => [],
                'message' => 'El servicio de mapa externo (OpenStreetMap) está ocupado o sin conexión temporalmente. Puedes crear las entidades manualmente con "+ Nueva Entidad".',
            ]);
        }

        // 3. Cargar tipos de entidad y entidades existentes para detectar duplicados y mapear tipo
        $typeEntities = TypeEntity::where('active', 'Si')->get(['id', 'name']);
        $existingQuery = Entity::withTrashed();
        if ($cityCode !== '') {
            $existingQuery->where('city_code', $cityCode);
        } elseif ($stateCode !== '') {
            $existingQuery->where('state_code', $stateCode);
        }
        $existingEntities = $existingQuery->get(['id', 'name', 'latitude', 'longitude', 'active', 'deleted_at']);

        $seenNames = [];
        $discovered = [];

        foreach ($elements as $el) {
            $tags = $el['tags'] ?? [];
            $name = trim((string) ($tags['name'] ?? ''));
            if ($name === '' || mb_strlen($name, 'UTF-8') < 2) {
                continue;
            }

            $elLat = isset($el['lat']) ? (float) $el['lat'] : (isset($el['center']['lat']) ? (float) $el['center']['lat'] : null);
            $elLng = isset($el['lon']) ? (float) $el['lon'] : (isset($el['center']['lon']) ? (float) $el['center']['lon'] : null);
            if ($elLat === null || $elLng === null) {
                continue;
            }

            $normKey = Str::slug($name, '-');
            if (isset($seenNames[$normKey])) {
                continue;
            }
            $seenNames[$normKey] = true;

            $distKm = $this->haversineKm($lat, $lng, $elLat, $elLng);
            $categoryMeta = $this->inferPoiCategory($tags, $typeEntities);

            // Armar dirección legible desde tags OSM
            $addrParts = array_filter([
                $tags['addr:full'] ?? null,
                trim(($tags['addr:street'] ?? '') . ' ' . ($tags['addr:housenumber'] ?? '')),
                $tags['addr:suburb'] ?? ($tags['addr:neighbourhood'] ?? null),
            ]);
            $address = trim(implode(', ', array_unique($addrParts)));

            // Verificar si ya existe en BD
            $matchedExisting = null;
            foreach ($existingEntities as $ex) {
                if (Str::slug($ex->name, '-') === $normKey) {
                    $matchedExisting = $ex;
                    break;
                }
                $exLat = $this->parseCoordinate($ex->latitude);
                $exLng = $this->parseCoordinate($this->getEntityLongitude($ex));
                if ($exLat !== null && $exLng !== null) {
                    $sameSpotKm = $this->haversineKm($elLat, $elLng, $exLat, $exLng);
                    if ($sameSpotKm < 0.06 && similar_text(mb_strtolower($ex->name), mb_strtolower($name)) >= min(mb_strlen($ex->name), mb_strlen($name)) * 0.7) {
                        $matchedExisting = $ex;
                        break;
                    }
                }
            }

            $discovered[] = [
                'osm_id' => ($el['type'] ?? 'node') . '/' . ($el['id'] ?? ''),
                'name' => $name,
                'category_label' => $categoryMeta['label'],
                'category_group' => $categoryMeta['group'],
                'suggested_type_entity_id' => $categoryMeta['type_entity_id'],
                'address' => $address,
                'latitude' => number_format($elLat, 6, '.', ''),
                'longitude' => number_format($elLng, 6, '.', ''),
                'phone' => $tags['phone'] ?? ($tags['contact:phone'] ?? ''),
                'url' => $tags['website'] ?? ($tags['contact:website'] ?? ''),
                'email' => $tags['email'] ?? ($tags['contact:email'] ?? ''),
                'map_link' => 'https://www.google.com/maps/search/?api=1&query=' . number_format($elLat, 6, '.', '') . ',' . number_format($elLng, 6, '.', ''),
                'distance_km' => round($distKm, 3),
                'distance_label' => $this->formatDistance($distKm),
                'already_exists' => $matchedExisting !== null,
                'existing_entity_id' => $matchedExisting ? (int) $matchedExisting->id : null,
                'existing_is_trashed' => $matchedExisting ? !is_null($matchedExisting->deleted_at) : false,
            ];
        }

        usort($discovered, fn($a, $b) => $a['distance_km'] <=> $b['distance_km']);
        $discovered = array_slice($discovered, 0, 60);

        return response()->json([
            'success' => true,
            'external_unavailable' => false,
            'center' => [
                'latitude' => round($lat, 6),
                'longitude' => round($lng, 6),
                'source' => $coordsSource,
            ],
            'radius_km' => $radiusKm,
            'count' => count($discovered),
            'items' => $discovered,
        ]);
    }

    protected function buildOverpassFilters(string $category, int $r, float $lat, float $lng): array
    {
        $around = "around:{$r},{$lat},{$lng}";
        $groups = [
            'education' => [
                "nwr[amenity~\"^(school|university|college|kindergarten)$\"][name]({$around});",
            ],
            'health' => [
                "nwr[amenity~\"^(hospital|clinic|doctors|pharmacy)$\"][name]({$around});",
            ],
            'shopping' => [
                "nwr[shop~\"^(mall|supermarket|department_store|convenience)$\"][name]({$around});",
                "nwr[amenity=\"marketplace\"][name]({$around});",
            ],
            'finance' => [
                "nwr[amenity=\"bank\"][name]({$around});",
            ],
            'parks' => [
                "nwr[leisure~\"^(park|sports_centre|fitness_centre|stadium)$\"][name]({$around});",
                "nwr[amenity~\"^(place_of_worship|library|theatre|cinema)$\"][name]({$around});",
            ],
            'transport' => [
                "nwr[amenity~\"^(bus_station|police|fire_station|fuel)$\"][name]({$around});",
                "nwr[public_transport=\"station\"][name]({$around});",
            ],
        ];

        if ($category !== 'all' && isset($groups[$category])) {
            return $groups[$category];
        }

        $all = [];
        foreach ($groups as $lines) {
            foreach ($lines as $line) {
                $all[] = $line;
            }
        }
        return $all;
    }

    protected function inferPoiCategory(array $tags, $typeEntities): array
    {
        $amenity = $tags['amenity'] ?? '';
        $shop = $tags['shop'] ?? '';
        $leisure = $tags['leisure'] ?? '';
        $pt = $tags['public_transport'] ?? '';

        $label = 'Entidad / Punto de interés';
        $group = 'services';
        $keywords = [];

        if (in_array($amenity, ['university', 'college'])) {
            $label = 'Universidad / Educación Superior';
            $group = 'education';
            $keywords = ['universidad', 'educa', 'instituc', 'academia'];
        } elseif (in_array($amenity, ['school', 'kindergarten'])) {
            $label = 'Colegio / Escuela';
            $group = 'education';
            $keywords = ['colegio', 'escuela', 'educa', 'jard'];
        } elseif (in_array($amenity, ['hospital', 'clinic', 'doctors'])) {
            $label = 'Hospital / Clínica';
            $group = 'health';
            $keywords = ['hospital', 'clinic', 'clínic', 'salud', 'medic', 'ips'];
        } elseif ($amenity === 'pharmacy') {
            $label = 'Droguería / Farmacia';
            $group = 'health';
            $keywords = ['drogu', 'farmac', 'salud'];
        } elseif ($shop === 'mall' || $shop === 'department_store') {
            $label = 'Centro Comercial';
            $group = 'shopping';
            $keywords = ['comercial', 'mall', 'tienda'];
        } elseif (in_array($shop, ['supermarket', 'convenience']) || $amenity === 'marketplace') {
            $label = 'Supermercado / Mercado';
            $group = 'shopping';
            $keywords = ['supermercado', 'mercado', 'comercio', 'tienda'];
        } elseif ($amenity === 'bank') {
            $label = 'Banco / Entidad Financiera';
            $group = 'finance';
            $keywords = ['banco', 'financ', 'cajero'];
        } elseif (in_array($leisure, ['park', 'sports_centre', 'fitness_centre', 'stadium'])) {
            $label = 'Parque / Deporte';
            $group = 'parks';
            $keywords = ['parque', 'deport', 'gimnas', 'recrea'];
        } elseif ($amenity === 'place_of_worship') {
            $label = 'Iglesia / Templo';
            $group = 'parks';
            $keywords = ['iglesia', 'parroquia', 'templo', 'relig'];
        } elseif (in_array($amenity, ['bus_station', 'fuel']) || $pt === 'station') {
            $label = 'Transporte / Estación';
            $group = 'transport';
            $keywords = ['transporte', 'terminal', 'estacion', 'estación', 'gasolin'];
        } elseif (in_array($amenity, ['police', 'fire_station'])) {
            $label = 'Seguridad / Emergencias';
            $group = 'transport';
            $keywords = ['polic', 'cai', 'bomber', 'seguridad', 'gobiern'];
        } elseif (in_array($amenity, ['library', 'theatre', 'cinema'])) {
            $label = 'Cultura / Entretenimiento';
            $group = 'parks';
            $keywords = ['cultur', 'bibliot', 'teatro', 'cine'];
        }

        $matchedTypeId = null;
        foreach ($typeEntities as $te) {
            $teName = mb_strtolower($te->name, 'UTF-8');
            foreach ($keywords as $kw) {
                if (mb_strpos($teName, $kw, 0, 'UTF-8') !== false) {
                    $matchedTypeId = (int) $te->id;
                    break 2;
                }
            }
        }

        return [
            'label' => $label,
            'group' => $group,
            'type_entity_id' => $matchedTypeId,
        ];
    }

    public function showEntity(int $id)
    {
        $this->authorizeCatalogAction('view-entity');
        $entity = Entity::withTrashed()->with(['type_entity', 'city', 'state', 'neighborhood'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'entity' => $this->formatEntity($entity),
        ]);
    }

    public function storeEntity(Request $request)
    {
        $this->authorizeCatalogAction('create-entity');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nit' => 'nullable|string|max:30',
            'type_entity_id' => 'nullable|exists:type_entities,id',
            'country_code' => 'required|string|max:3|exists:countries,country_code',
            'state_code' => 'required|string|max:3|exists:states,state_code',
            'city_code' => 'required|string|max:6|exists:cities,city_code',
            'neighborhood_code' => 'nullable|string|max:60|exists:neighborhoods,neighborhood_code',
            'type_direction_id' => 'nullable|exists:type_directions,id',
            'complement' => 'nullable|string|max:100',
            'numeral' => 'nullable|string|max:100',
            'stripe' => 'nullable|string|max:100',
            'additional' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'latitude' => 'nullable|string|max:60',
            'longitude' => 'nullable|string|max:60',
            'map_link' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:40',
            'email' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
            'zipcode' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'active' => 'nullable|in:Si,No',
        ], [
            'name.required' => 'El nombre de la entidad es obligatorio.',
            'country_code.required' => 'Selecciona el país de la entidad.',
            'state_code.required' => 'Selecciona el departamento de la entidad.',
            'city_code.required' => 'Selecciona la ciudad de la entidad.',
        ]);

        $cleanName = trim($validated['name']);

        // Evitar duplicados exactos en la misma ciudad
        $existing = Entity::withTrashed()
            ->where('city_code', $validated['city_code'])
            ->whereRaw('LOWER(name) = ?', [mb_strtolower($cleanName, 'UTF-8')])
            ->first();

        if ($existing) {
            if ($existing->trashed()) {
                $existing->restore();
            }
            $existing->active = $validated['active'] ?? 'Si';
            if (!empty($validated['latitude'])) {
                $existing->latitude = trim($validated['latitude']);
            }
            if (!empty($validated['longitude'])) {
                $this->assignEntityLongitude($existing, trim($validated['longitude']));
            }
            if (!empty($validated['address']) && empty($existing->address)) {
                $existing->address = trim($validated['address']);
            }
            if (!empty($validated['type_entity_id']) && empty($existing->type_entity_id)) {
                $existing->type_entity_id = $validated['type_entity_id'];
            }
            $existing->save();
            $existing->load(['type_entity', 'city', 'state', 'neighborhood']);

            return response()->json([
                'success' => true,
                'reused' => true,
                'entity' => $this->formatEntity($existing),
                'message' => 'La entidad ya existía en esta ciudad; fue activada y seleccionada.',
            ]);
        }

        $entity = new Entity();
        $this->fillEntityFields($entity, $validated);
        $entity->entity_code = $validated['country_code'] . '-' . $validated['state_code'] . '-' . $validated['city_code'] . '-' . strtoupper(Str::random(5));
        $entity->save();

        // Actualizar código definitivo con su ID (igual a EntityController::store)
        $entity->entity_code = trim(implode('-', array_filter([
            $entity->country_code,
            $entity->state_code,
            $entity->city_code,
            $entity->neighborhood_code,
            $entity->id,
        ])));
        $entity->save();
        $entity->load(['type_entity', 'city', 'state', 'neighborhood']);

        return response()->json([
            'success' => true,
            'reused' => false,
            'entity' => $this->formatEntity($entity),
            'message' => 'Entidad creada y seleccionada correctamente.',
        ], 201);
    }

    public function updateEntity(Request $request, int $id)
    {
        $this->authorizeCatalogAction('update-entity');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nit' => 'nullable|string|max:30',
            'type_entity_id' => 'nullable|exists:type_entities,id',
            'country_code' => 'required|string|max:3|exists:countries,country_code',
            'state_code' => 'required|string|max:3|exists:states,state_code',
            'city_code' => 'required|string|max:6|exists:cities,city_code',
            'neighborhood_code' => 'nullable|string|max:60|exists:neighborhoods,neighborhood_code',
            'type_direction_id' => 'nullable|exists:type_directions,id',
            'complement' => 'nullable|string|max:100',
            'numeral' => 'nullable|string|max:100',
            'stripe' => 'nullable|string|max:100',
            'additional' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'latitude' => 'nullable|string|max:60',
            'longitude' => 'nullable|string|max:60',
            'map_link' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:40',
            'email' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
            'zipcode' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'active' => 'nullable|in:Si,No',
        ], [
            'name.required' => 'El nombre de la entidad es obligatorio.',
        ]);

        $entity = Entity::withTrashed()->findOrFail($id);
        $this->fillEntityFields($entity, $validated);
        if (($validated['active'] ?? 'Si') === 'Si' && $entity->trashed()) {
            $entity->restore();
        }
        $entity->save();
        $entity->load(['type_entity', 'city', 'state', 'neighborhood']);

        return response()->json([
            'success' => true,
            'entity' => $this->formatEntity($entity),
            'message' => 'Entidad actualizada correctamente.',
        ]);
    }

    protected function assignEntityLongitude(Entity $entity, ?string $lng): void
    {
        if (Schema::hasColumn('entities', 'longitude')) {
            $entity->longitude = $lng;
        }
        if (Schema::hasColumn('entities', 'length')) {
            $entity->length = $lng;
        }
    }

    protected function fillEntityFields(Entity $entity, array $data): void
    {
        $simpleFields = [
            'name', 'nit', 'type_entity_id', 'country_code', 'state_code', 'city_code',
            'neighborhood_code', 'type_direction_id', 'complement', 'numeral', 'stripe',
            'additional', 'latitude', 'map_link', 'phone', 'email', 'url', 'zipcode', 'description',
        ];

        foreach ($simpleFields as $col) {
            if (array_key_exists($col, $data) && Schema::hasColumn('entities', $col)) {
                $val = $data[$col];
                $entity->{$col} = is_string($val) ? (trim($val) === '' ? null : trim($val)) : $val;
            }
        }

        if (array_key_exists('longitude', $data)) {
            $lng = is_string($data['longitude']) && trim($data['longitude']) !== '' ? trim($data['longitude']) : null;
            $this->assignEntityLongitude($entity, $lng);
        }

        $address = isset($data['address']) ? trim((string) $data['address']) : '';
        if ($address === '') {
            $cityName = optional(City::where('city_code', $data['city_code'])->first())->city_name;
            $stateName = optional(State::where('state_code', $data['state_code'])->first())->state_name;
            $address = trim(implode(', ', array_filter([$cityName, $stateName]))) ?: 'Sin dirección registrada';
        }
        if (Schema::hasColumn('entities', 'address')) {
            $entity->address = $address;
        }

        if (Schema::hasColumn('entities', 'active')) {
            $entity->active = $data['active'] ?? ($entity->active ?: 'Si');
        }
    }

    public function toggleEntityActive(int $id)
    {
        $this->authorizeCatalogAction('update-entity');

        $entity = Entity::withTrashed()->findOrFail($id);
        if ($entity->trashed()) {
            $entity->restore();
            $entity->active = 'Si';
        } else {
            $entity->active = ($entity->active === 'Si' || $entity->active === null) ? 'No' : 'Si';
        }
        $entity->save();
        $entity->load(['type_entity', 'city', 'state', 'neighborhood']);

        return response()->json([
            'success' => true,
            'entity' => $this->formatEntity($entity),
            'message' => $entity->active === 'Si' ? 'Entidad activada correctamente.' : 'Entidad desactivada correctamente.',
        ]);
    }

    public function destroyEntity(int $id)
    {
        $this->authorizeCatalogAction('delete-entity');

        $entity = Entity::withTrashed()->findOrFail($id);
        if (Schema::hasColumn('entities', 'active')) {
            $entity->active = 'No';
            $entity->save();
        }
        if (!$entity->trashed()) {
            $entity->delete();
        }
        $entity->load(['type_entity', 'city', 'state', 'neighborhood']);

        return response()->json([
            'success' => true,
            'entity' => $this->formatEntity($entity),
            'message' => 'Entidad enviada a la papelera.',
        ]);
    }

    public function restoreEntity(int $id)
    {
        $this->authorizeCatalogAction('restore-entity');

        $entity = Entity::withTrashed()->findOrFail($id);
        if ($entity->trashed()) {
            $entity->restore();
        }
        if (Schema::hasColumn('entities', 'active')) {
            $entity->active = 'Si';
        }
        $entity->save();
        $entity->load(['type_entity', 'city', 'state', 'neighborhood']);

        return response()->json([
            'success' => true,
            'entity' => $this->formatEntity($entity),
            'message' => 'Entidad restaurada y activada correctamente.',
        ]);
    }

    public function quickStoreTypeEntity(Request $request)
    {
        $this->authorizeCatalogAction('create-entity');

        $validated = $request->validate([
            'name' => 'required|string|max:100',
        ], [
            'name.required' => 'Escribe el nombre del tipo de entidad.',
        ]);

        $cleanName = trim($validated['name']);
        $existing = TypeEntity::withTrashed()
            ->whereRaw('LOWER(name) = ?', [mb_strtolower($cleanName, 'UTF-8')])
            ->first();

        if ($existing) {
            if ($existing->trashed()) {
                $existing->restore();
            }
            $existing->active = 'Si';
            $existing->save();
            return response()->json(['success' => true, 'type_entity' => $existing]);
        }

        $type = TypeEntity::create([
            'name' => $cleanName,
            'prefix' => strtoupper(Str::substr(Str::slug($cleanName, ''), 0, 5)),
            'active' => 'Si',
        ]);

        return response()->json(['success' => true, 'type_entity' => $type], 201);
    }
}
