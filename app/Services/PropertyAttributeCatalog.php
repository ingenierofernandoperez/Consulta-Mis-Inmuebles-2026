<?php

namespace App\Services;

use App\Models\ExternalAttribute;
use App\Models\IndustryAttribute;
use App\Models\InternalAttribute;
use App\Models\Property;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PropertyAttributeCatalog
{
    /**
     * Catálogo canónico completo y correctamente clasificado para el sector inmobiliario colombiano.
     */
    public static function catalog(): array
    {
        return [
            'internal' => [
                'Admite mascotas',
                'Agua potable',
                'Aire acondicionado',
                'Alarma interna',
                'Armarios empotrados',
                'Balcón',
                'Baño auxiliar',
                'Baño de servicio',
                'Baño en habitación principal',
                'Barra estilo americano',
                'Calentador a gas',
                'Calentador eléctrico',
                'Chimenea',
                'Citófono / intercomunicador',
                'Clósets',
                'Cocina equipada',
                'Cocina integral',
                'Cocina tipo americano',
                'Comedor auxiliar',
                'Conexión a internet / fibra óptica',
                'Depósito / cuarto útil',
                'Despensa',
                'Doble ventana / aislamiento acústico',
                'Domótica / casa inteligente',
                'Ducha con división en vidrio',
                'Dúplex',
                'Electricidad / energía trifásica',
                'Escaleras internas',
                'Estudio / biblioteca',
                'Gas domiciliario',
                'Habitación de servicio',
                'Hall de alcobas',
                'Horno y estufa empotrada',
                'Iluminación natural',
                'Jacuzzi / tina',
                'Penthouse',
                'Puerta de seguridad',
                'Remodelado',
                'Sala comedor',
                'Sala de estar / TV',
                'Sala de usos múltiples',
                'Suelo de cerámica / mármol',
                'Suelo laminado / madera',
                'Techo en drywall / luces LED',
                'Vestier / walk-in closet',
                'Vista panorámica',
                'Zona de lavandería',
            ],
            'external' => [
                'Acceso para discapacitados / rampa',
                'Acceso pavimentado',
                'Antejardín',
                'Árboles frutales',
                'Área social',
                'Ascensor',
                'Ascensor de carga',
                'Bahía exterior de parqueo',
                'Barbacoa / parrilla / BBQ',
                'Bicicletero',
                'Cancha de baloncesto',
                'Cancha de fútbol',
                'Cancha de tenis',
                'Cancha múltiple / squash',
                'Circuito cerrado de TV (CCTV)',
                'Club house',
                'Cochera / garaje independiente',
                'Coworking / sala de juntas',
                'Establos / pesebreras',
                'Garita de entrada',
                'Gimnasio',
                'Jardín',
                'Kiosko',
                'Nacimiento de agua',
                'Panel solar / energía renovable',
                'Parqueadero cubierto',
                'Parqueadero doble',
                'Parqueadero de visitantes',
                'Patio',
                'Piscina',
                'Piscina climatizada',
                'Piscina para niños',
                'Planta eléctrica',
                'Portería / recepción',
                'Portón eléctrico',
                'Pozo de agua natural',
                'Sala de juegos / cine',
                'Salón comunal',
                'Sauna / turco',
                'Shut de basuras',
                'Sistema de riego',
                'Tanque de reserva de agua',
                'Terraza',
                'Terraza comunal / rooftop',
                'Urbanización cerrada',
                'Vigilancia 24/7',
                'Zona campestre',
                'Zona de carga y descarga',
                'Zona infantil',
                'Zona para mascotas (Pet Zone)',
                'Zonas verdes',
            ],
            'industry' => [
                'Alcantarillado / acueducto',
                'Alumbrado público',
                'Bancos / cajeros cercanos',
                'Calles pavimentadas',
                'Centros comerciales cercanos',
                'Centros deportivos cercanos',
                'Cerca a transporte público',
                'Cerca a zona urbana',
                'Ciclorruta cercana',
                'Clínicas / hospitales cercanos',
                'Colegios / universidades cercanos',
                'Comercio cercano',
                'Estación de policía / CAI cercano',
                'Fácil acceso vehicular',
                'Farmacias cercanas',
                'Iglesias / centros religiosos cercanos',
                'Parques y zonas recreativas',
                'Sector comercial',
                'Sector industrial',
                'Sector mixto',
                'Sector residencial',
                'Seguridad en el sector',
                'Sobre vía principal',
                'Sobre vía secundaria',
                'Supermercados cercanos',
                'Terminal / aeropuerto cercano',
                'Vías principales cercanas',
                'Zona de alta valorización',
                'Zona empresarial / financiera',
                'Zona gastronómica',
                'Zona tranquila / bajo ruido',
                'Zona turística',
                'Zona universitaria',
            ],
        ];
    }

    /**
     * Alias normalizados (slug -> ['target' => tipo, 'canonical' => Nombre canónico opcional])
     * para detectar atributos mal clasificados, con errores ortográficos o sinónimos frecuentes.
     */
    public static function classificationRules(): array
    {
        $rules = [];

        // 1. Todos los canónicos apuntan a su propia categoría
        foreach (self::catalog() as $type => $names) {
            foreach ($names as $name) {
                $slug = Str::slug($name, '-');
                $rules[$slug] = ['target' => $type, 'canonical' => $name];
            }
        }

        // 2. Sinónimos y variantes comunes mal ubicadas o con escritura incompleta
        $aliases = [
            // Internos
            'aire-acondicionado' => ['internal', 'Aire acondicionado'],
            'aires-acondicionados' => ['internal', 'Aire acondicionado'],
            'armario-empotrado' => ['internal', 'Armarios empotrados'],
            'armarios' => ['internal', 'Armarios empotrados'],
            'balcon' => ['internal', 'Balcón'],
            'bano-auxiliar' => ['internal', 'Baño auxiliar'],
            'bano-en-habitacion-principal' => ['internal', 'Baño en habitación principal'],
            'bano-principal' => ['internal', 'Baño en habitación principal'],
            'bano-servicio' => ['internal', 'Baño de servicio'],
            'calentador' => ['internal', 'Calentador a gas'],
            'citofono' => ['internal', 'Citófono / intercomunicador'],
            'citofono-intercomunicador' => ['internal', 'Citófono / intercomunicador'],
            'closet' => ['internal', 'Clósets'],
            'closets' => ['internal', 'Clósets'],
            'cocina-integral' => ['internal', 'Cocina integral'],
            'cocina-equipada' => ['internal', 'Cocina equipada'],
            'cocina-americana' => ['internal', 'Cocina tipo americano'],
            'barra-americana' => ['internal', 'Barra estilo americano'],
            'cuarto-util' => ['internal', 'Depósito / cuarto útil'],
            'deposito' => ['internal', 'Depósito / cuarto útil'],
            'deposito-bodega' => ['internal', 'Depósito / cuarto útil'],
            'bodega' => ['internal', 'Depósito / cuarto útil'],
            'doble-ventana' => ['internal', 'Doble ventana / aislamiento acústico'],
            'domotica' => ['internal', 'Domótica / casa inteligente'],
            'estudio' => ['internal', 'Estudio / biblioteca'],
            'biblioteca' => ['internal', 'Estudio / biblioteca'],
            'gas-domiciliario' => ['internal', 'Gas domiciliario'],
            'gas-natural' => ['internal', 'Gas domiciliario'],
            'instalacion-de-gas' => ['internal', 'Gas domiciliario'],
            'hall' => ['internal', 'Hall de alcobas'],
            'escaleras' => ['internal', 'Escaleras internas'],
            'duplex' => ['internal', 'Dúplex'],
            'penthouse' => ['internal', 'Penthouse'],
            'habitacion-de-servicio' => ['internal', 'Habitación de servicio'],
            'cuarto-de-servicio' => ['internal', 'Habitación de servicio'],
            'internet' => ['internal', 'Conexión a internet / fibra óptica'],
            'fibra-optica' => ['internal', 'Conexión a internet / fibra óptica'],
            'jacuzzi' => ['internal', 'Jacuzzi / tina'],
            'tina' => ['internal', 'Jacuzzi / tina'],
            'lavanderia' => ['internal', 'Zona de lavandería'],
            'zona-de-ropas' => ['internal', 'Zona de lavandería'],
            'patio-de-ropas' => ['internal', 'Zona de lavandería'],
            'puerta-de-seguridad' => ['internal', 'Puerta de seguridad'],
            'vestier' => ['internal', 'Vestier / walk-in closet'],
            'walk-in-closet' => ['internal', 'Vestier / walk-in closet'],
            'vista-panoramica' => ['internal', 'Vista panorámica'],
            'suelo-ceramica-marmol' => ['internal', 'Suelo de cerámica / mármol'],
            'piso-laminado' => ['internal', 'Suelo laminado / madera'],
            'piso-en-madera' => ['internal', 'Suelo laminado / madera'],
            'pisos-en-madera' => ['internal', 'Suelo laminado / madera'],

            // Externos (edificio / conjunto / lote)
            'acceso-discapacitados' => ['external', 'Acceso para discapacitados / rampa'],
            'acceso-para-discapacitados' => ['external', 'Acceso para discapacitados / rampa'],
            'acceso-pavimentado' => ['external', 'Acceso pavimentado'],
            'arboles-frutales' => ['external', 'Árboles frutales'],
            'area-social' => ['external', 'Área social'],
            'zona-social' => ['external', 'Área social'],
            'ascensor' => ['external', 'Ascensor'],
            'ascensores' => ['external', 'Ascensor'],
            'bbq' => ['external', 'Barbacoa / parrilla / BBQ'],
            'zona-bbq' => ['external', 'Barbacoa / parrilla / BBQ'],
            'barbacoa' => ['external', 'Barbacoa / parrilla / BBQ'],
            'cancha-de-baloncesto' => ['external', 'Cancha de baloncesto'],
            'cancha-de-futbol' => ['external', 'Cancha de fútbol'],
            'cancha-de-tenis' => ['external', 'Cancha de tenis'],
            'cancha-multiple' => ['external', 'Cancha múltiple / squash'],
            'canchas-deportivas' => ['external', 'Cancha múltiple / squash'],
            'circuito-cerrado-de-tv' => ['external', 'Circuito cerrado de TV (CCTV)'],
            'cctv' => ['external', 'Circuito cerrado de TV (CCTV)'],
            'camaras-de-seguridad' => ['external', 'Circuito cerrado de TV (CCTV)'],
            'club-house' => ['external', 'Club house'],
            'cochera-garaje' => ['external', 'Cochera / garaje independiente'],
            'garaje' => ['external', 'Cochera / garaje independiente'],
            'doble-garaje' => ['external', 'Parqueadero doble'],
            'garaje-doble' => ['external', 'Parqueadero doble'],
            'garaje-cubierto' => ['external', 'Parqueadero cubierto'],
            'panel-solar' => ['external', 'Panel solar / energía renovable'],
            'paneles-solares' => ['external', 'Panel solar / energía renovable'],
            'porteria-vigilancia' => ['external', 'Portería / recepción'],
            'conjunto-cerrado' => ['external', 'Urbanización cerrada'],
            'urbanizacion-cerrada' => ['external', 'Urbanización cerrada'],
            'garita-de-entrada' => ['external', 'Garita de entrada'],
            'gimnasio' => ['external', 'Gimnasio'],
            'jardin' => ['external', 'Jardín'],
            'kiosco' => ['external', 'Kiosko'],
            'kiosko' => ['external', 'Kiosko'],
            'parqueadero-visitantes' => ['external', 'Parqueadero de visitantes'],
            'parqueadero-de-visitantes' => ['external', 'Parqueadero de visitantes'],
            'parqueadero-cubierto' => ['external', 'Parqueadero cubierto'],
            'patio' => ['external', 'Patio'],
            'piscina' => ['external', 'Piscina'],
            'planta-electrica' => ['external', 'Planta eléctrica'],
            'porteria' => ['external', 'Portería / recepción'],
            'porteria-recepcion' => ['external', 'Portería / recepción'],
            'porteria-24-horas' => ['external', 'Portería / recepción'],
            'recepcion' => ['external', 'Portería / recepción'],
            'porton-electrico' => ['external', 'Portón eléctrico'],
            'pozo-de-agua-natural' => ['external', 'Pozo de agua natural'],
            'salon-comunal' => ['external', 'Salón comunal'],
            'salon-social' => ['external', 'Salón comunal'],
            'sauna' => ['external', 'Sauna / turco'],
            'turco' => ['external', 'Sauna / turco'],
            'sauna-turco' => ['external', 'Sauna / turco'],
            'sistema-de-riego' => ['external', 'Sistema de riego'],
            'tanque-de-agua' => ['external', 'Tanque de reserva de agua'],
            'terraza' => ['external', 'Terraza'],
            'vigilancia' => ['external', 'Vigilancia 24/7'],
            'vigilancia-24-7' => ['external', 'Vigilancia 24/7'],
            'vigilancia-24-horas' => ['external', 'Vigilancia 24/7'],
            'vigilancia-privada' => ['external', 'Vigilancia 24/7'],
            'zona-campestre' => ['external', 'Zona campestre'],
            'zona-infantil' => ['external', 'Zona infantil'],
            'parque-infantil' => ['external', 'Zona infantil'],
            'juegos-infantiles' => ['external', 'Zona infantil'],
            'zonas-verdes' => ['external', 'Zonas verdes'],
            'zona-verde' => ['external', 'Zonas verdes'],
            'coworking' => ['external', 'Coworking / sala de juntas'],
            'pet-zone' => ['external', 'Zona para mascotas (Pet Zone)'],
            'shut-de-basuras' => ['external', 'Shut de basuras'],

            // Del sector (entorno / barrio)
            'alumbrado-publico' => ['industry', 'Alumbrado público'],
            'bancos-cercanos' => ['industry', 'Bancos / cajeros cercanos'],
            'calles-pavimentadas' => ['industry', 'Calles pavimentadas'],
            'centros-comerciales' => ['industry', 'Centros comerciales cercanos'],
            'centros-comerciales-cercanos' => ['industry', 'Centros comerciales cercanos'],
            'cerca-a-transporte-publico' => ['industry', 'Cerca a transporte público'],
            'transporte-publico-cercano' => ['industry', 'Cerca a transporte público'],
            'transporte-publico' => ['industry', 'Cerca a transporte público'],
            'cerca-a-zona-urbana' => ['industry', 'Cerca a zona urbana'],
            'ciclorruta' => ['industry', 'Ciclorruta cercana'],
            'clinicas-hospitales' => ['industry', 'Clínicas / hospitales cercanos'],
            'clinicas-hospitales-cercanos' => ['industry', 'Clínicas / hospitales cercanos'],
            'hospitales-cercanos' => ['industry', 'Clínicas / hospitales cercanos'],
            'colegios-universidades' => ['industry', 'Colegios / universidades cercanos'],
            'colegios-universidades-cercanos' => ['industry', 'Colegios / universidades cercanos'],
            'colegios-cercanos' => ['industry', 'Colegios / universidades cercanos'],
            'universidades-cercanas' => ['industry', 'Colegios / universidades cercanos'],
            'comercio-cercano' => ['industry', 'Comercio cercano'],
            'zona-comercial' => ['industry', 'Sector comercial'],
            'sector-comercial' => ['industry', 'Sector comercial'],
            'zona-residencial' => ['industry', 'Sector residencial'],
            'sector-residencial' => ['industry', 'Sector residencial'],
            'zona-industrial' => ['industry', 'Sector industrial'],
            'sector-industrial' => ['industry', 'Sector industrial'],
            'parques-cercanos' => ['industry', 'Parques y zonas recreativas'],
            'parques-y-zonas-recreativas' => ['industry', 'Parques y zonas recreativas'],
            'sobre-via-principal' => ['industry', 'Sobre vía principal'],
            'sobre-via-secundaria' => ['industry', 'Sobre vía secundaria'],
            'supermercados' => ['industry', 'Supermercados cercanos'],
            'supermercados-cercanos' => ['industry', 'Supermercados cercanos'],
            'vias-principales' => ['industry', 'Vías principales cercanas'],
            'vias-principales-cercanas' => ['industry', 'Vías principales cercanas'],
            'alta-valorizacion' => ['industry', 'Zona de alta valorización'],
            'zona-de-alta-valorizacion' => ['industry', 'Zona de alta valorización'],
            'zona-gastronomica' => ['industry', 'Zona gastronómica'],
            'zona-turistica' => ['industry', 'Zona turística'],
            'zona-universitaria' => ['industry', 'Zona universitaria'],
            'seguridad-en-el-sector' => ['industry', 'Seguridad en el sector'],
        ];

        foreach ($aliases as $aliasSlug => $info) {
            if (!isset($rules[$aliasSlug])) {
                $rules[$aliasSlug] = ['target' => $info[0], 'canonical' => $info[1]];
            }
        }

        return $rules;
    }

    /**
     * Reorganiza los atributos existentes (mueve los mal clasificados conservando todas las
     * referencias en `properties`, corrige ortografía/tildes canónicas y crea los faltantes).
     * 100% idempotente.
     */
    public static function reorganizeAndSeed(): array
    {
        $summary = [
            'moved' => 0,
            'merged' => 0,
            'renamed' => 0,
            'created' => 0,
            'restored' => 0,
            'properties_migrated' => 0,
            'details' => [],
        ];

        if (
            !Schema::hasTable('internal_attributes')
            || !Schema::hasTable('external_attributes')
            || !Schema::hasTable('industry_attributes')
        ) {
            return $summary;
        }

        $meta = [
            'internal' => ['model' => InternalAttribute::class, 'column' => 'internal_attributes'],
            'external' => ['model' => ExternalAttribute::class, 'column' => 'external_attributes'],
            'industry' => ['model' => IndustryAttribute::class, 'column' => 'industry_attributes'],
        ];

        $rules = self::classificationRules();
        $hasPropertiesTable = Schema::hasTable('properties');

        DB::transaction(function () use ($meta, $rules, $hasPropertiesTable, &$summary) {
            // PASO 1: Detectar atributos mal ubicados y moverlos a su tabla correcta migrando `properties`
            foreach ($meta as $sourceType => $sourceInfo) {
                $sourceClass = $sourceInfo['model'];
                $rows = $sourceClass::whereNull('deleted_at')->get();

                foreach ($rows as $row) {
                    $cleanName = trim((string) $row->name);
                    if ($cleanName === '') {
                        continue;
                    }
                    $slug = Str::slug($cleanName, '-');
                    if (!isset($rules[$slug])) {
                        continue;
                    }

                    $targetType = $rules[$slug]['target'];
                    $canonicalName = $rules[$slug]['canonical'];
                    $canonicalSlug = Str::slug($canonicalName, '-');

                    // Caso A: Está en la tabla correcta -> normalizar nombre o fusionar duplicado sinónimo en la misma tabla
                    if ($targetType === $sourceType) {
                        if ($row->name !== $canonicalName) {
                            $existingCanonical = $sourceClass::withTrashed()
                                ->where('id', '!=', $row->id)
                                ->where(function ($q) use ($canonicalSlug, $canonicalName) {
                                    $q->where('slug', $canonicalSlug)
                                        ->orWhereRaw('LOWER(name) = ?', [mb_strtolower($canonicalName, 'UTF-8')]);
                                })
                                ->first();

                            if (!$existingCanonical) {
                                $row->name = $canonicalName;
                                $row->slug = $canonicalSlug;
                                $row->save();
                                $summary['renamed']++;
                            } else {
                                // Fusionar referencias de inmuebles del alias hacia el registro canónico y retirar el duplicado
                                if ($existingCanonical->trashed()) {
                                    $existingCanonical->restore();
                                    $summary['restored']++;
                                }
                                $existingCanonical->active = 'Si';
                                $existingCanonical->name = $canonicalName;
                                $existingCanonical->slug = $canonicalSlug;
                                $existingCanonical->save();

                                if ($hasPropertiesTable) {
                                    $col = $sourceInfo['column'];
                                    $oldId = (int) $row->id;
                                    $newId = (int) $existingCanonical->id;
                                    Property::withTrashed()
                                        ->whereNotNull($col)
                                        ->select(['id', $col])
                                        ->chunkById(200, function ($properties) use ($col, $oldId, $newId, &$summary) {
                                            foreach ($properties as $prop) {
                                                $arr = is_array($prop->{$col}) ? $prop->{$col} : [];
                                                $strArr = array_map('strval', $arr);
                                                if (!in_array((string) $oldId, $strArr, true)) {
                                                    continue;
                                                }
                                                $updated = array_values(array_filter($arr, fn($v) => (string) $v !== (string) $oldId));
                                                if (!in_array((string) $newId, array_map('strval', $updated), true)) {
                                                    $updated[] = (string) $newId;
                                                }
                                                $prop->{$col} = array_values($updated);
                                                $prop->save();
                                                $summary['properties_migrated']++;
                                            }
                                        });
                                }

                                $row->active = 'No';
                                $row->save();
                                if (!$row->trashed()) {
                                    $row->delete();
                                }
                                $summary['merged']++;
                                $summary['details'][] = "{$cleanName} -> fusionado con {$canonicalName}";
                            }
                        }
                        continue;
                    }

                    // Caso B: Está en una tabla INCORRECTA -> mover a targetType y migrar referencias en `properties`
                    $targetClass = $meta[$targetType]['model'];
                    $dest = $targetClass::withTrashed()
                        ->where(function ($q) use ($canonicalSlug, $slug, $canonicalName) {
                            $q->where('slug', $canonicalSlug)
                                ->orWhere('slug', $slug)
                                ->orWhereRaw('LOWER(name) = ?', [mb_strtolower($canonicalName, 'UTF-8')]);
                        })
                        ->first();

                    if ($dest) {
                        if ($dest->trashed()) {
                            $dest->restore();
                            $summary['restored']++;
                        }
                        if ($dest->active !== 'Si' && $row->active === 'Si') {
                            $dest->active = 'Si';
                        }
                        $dest->name = $canonicalName;
                        $dest->slug = $canonicalSlug;
                        $dest->save();
                    } else {
                        $dest = $targetClass::create([
                            'name' => $canonicalName,
                            'slug' => $canonicalSlug,
                            'active' => $row->active ?: 'Si',
                        ]);
                        $summary['created']++;
                    }

                    if ($hasPropertiesTable) {
                        $fromCol = $sourceInfo['column'];
                        $toCol = $meta[$targetType]['column'];
                        $oldId = (int) $row->id;
                        $newId = (int) $dest->id;

                        Property::withTrashed()
                            ->whereNotNull($fromCol)
                            ->select(['id', $fromCol, $toCol])
                            ->chunkById(200, function ($properties) use ($fromCol, $toCol, $oldId, $newId, &$summary) {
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
                                    $summary['properties_migrated']++;
                                }
                            });
                    }

                    // Enviar a papelera el origen mal ubicado
                    $row->active = 'No';
                    $row->save();
                    if (!$row->trashed()) {
                        $row->delete();
                    }

                    $summary['moved']++;
                    $summary['details'][] = "{$cleanName} ({$sourceType} -> {$targetType})";
                }
            }

            // PASO 2: Sembrar los atributos canónicos faltantes en cada categoría (sin duplicar)
            foreach (self::catalog() as $type => $names) {
                $modelClass = $meta[$type]['model'];
                foreach ($names as $name) {
                    $slug = Str::slug($name, '-');
                    $existing = $modelClass::withTrashed()
                        ->where(function ($q) use ($slug, $name) {
                            $q->where('slug', $slug)
                                ->orWhereRaw('LOWER(name) = ?', [mb_strtolower($name, 'UTF-8')]);
                        })
                        ->first();

                    if ($existing) {
                        // Si ya existe activo, no tocar; si fue borrado previamente por el usuario, respetar o dejar intacto salvo si quedó incompleto
                        continue;
                    }

                    $modelClass::create([
                        'name' => $name,
                        'slug' => $slug,
                        'active' => 'Si',
                    ]);
                    $summary['created']++;
                }
            }
        });

        return $summary;
    }
}
