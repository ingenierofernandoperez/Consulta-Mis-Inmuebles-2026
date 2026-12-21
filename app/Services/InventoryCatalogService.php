<?php

namespace App\Services;

class InventoryCatalogService
{
    /**
     * Estructura oficial completa del formato institucional (15 espacios) — 100% dinámica.
     * Cada espacio puede activarse/desactivarse, duplicarse o personalizarse según el inmueble real.
     */
    public static function defaultSpaces(): array
    {
        $makeItems = function (array $names): array {
            $out = [];
            foreach ($names as $entry) {
                $isSub = false;
                $label = $entry;
                if (is_array($entry)) {
                    $label = $entry[0];
                    $isSub = !empty($entry[1]);
                }
                $out[] = [
                    'name' => $label,
                    'is_sub' => $isSub,
                    'qty' => '',
                    'material' => '',
                    'init_state' => '', // B, R, M o vacío
                    'init_obs' => '',
                    'final_state' => '',
                    'final_obs' => '',
                ];
            }
            return $out;
        };

        $bathItems = [
            'PUERTA', 'MARCO PUERTA', 'CERRADURA', 'VENTANAS', 'VIDRIOS',
            'LAVAMANOS', 'SANITARIO', 'GRIFERÍA SANITARIO', 'TOALLERO', 'JABONERA',
            'CEPILLERO', 'DUCHA', 'GRIFERÍA DUCHA', 'ESPEJOS', 'GABINETES',
            'DIVISIONES', 'PISOS', 'PAREDES', 'TOMAS', 'INTERRUPTORES',
            'PLAFONES', 'APLIQUES', 'TINA', 'REJILLAS',
        ];

        $bedroomItems = [
            'PUERTA', 'MARCO PUERTA', 'CERRADURA', 'VENTANAS', 'VIDRIOS',
            'REJAS', 'PISOS', 'ALFOMBRAS', 'PAREDES', 'CORTINEROS',
            'TECHOS', 'TOMAS', 'INTERRUPTORES', 'PLAFONES', 'APLIQUES',
            'LÁMPARAS', 'GUARDA ESCOBAS',
            'CLOSETS', ['ENTREPAÑOS', true], ['CAJONES', true], ['PUERTAS', true],
        ];

        return [
            [
                'key' => 'entrada',
                'name' => 'ENTRADA',
                'enabled' => true,
                'items' => $makeItems([
                    'PUERTA PRINCIPAL', 'MARCO DE PUERTA', 'CERRADURA PUERTA PPAL',
                    'OTRAS PUERTAS', 'CERRADURA OTRAS PUERTAS', 'VENTANAS',
                    'VIDRIOS ESPECIALES', 'OTROS VIDRIOS', 'REJAS', 'PISOS',
                    'PAREDES', 'ALFOMBRAS', 'TECHOS', 'DIVISIONES', 'ESCALERAS',
                ]),
            ],
            [
                'key' => 'elementos_electronicos',
                'name' => 'ELEMENTOS ELECTRÓNICOS Y ELÉCTRICOS',
                'enabled' => true,
                'items' => $makeItems([
                    'TELÉFONOS', 'CITÓFONOS', 'INTERRUPTORES', 'TOMAS',
                    'ROSETAS', 'CONTADOR DE LUZ', 'CAJA DE FUSIBLES / BREAKERS',
                    'LÁMPARAS', 'APLIQUES',
                ]),
            ],
            [
                'key' => 'comedor_auxiliar',
                'name' => 'COMEDOR AUXILIAR',
                'enabled' => true,
                'items' => $makeItems([
                    'PUERTAS', 'MARCO DE PUERTA', 'CERRADURA', 'VENTANA',
                    'VIDRIOS', 'REJAS', 'PISOS', 'PAREDES', 'TECHOS',
                    'TOMAS', 'INTERRUPTORES', 'ROSETAS', 'APLIQUES',
                    'LÁMPARAS', 'GUARDA ESCOBAS',
                ]),
            ],
            [
                'key' => 'sala_comedor',
                'name' => 'SALA COMEDOR',
                'enabled' => true,
                'items' => $makeItems([
                    'PUERTAS', 'CERRADURA', 'VENTANA', 'VIDRIOS', 'REJAS',
                    'PISOS', 'PAREDES', 'ALFOMBRAS', 'TECHOS', 'TOMAS',
                    'INTERRUPTORES', 'ROSETAS', 'APLIQUES', 'LÁMPARAS',
                    'GUARDA ESCOBAS', 'CORTINEROS', 'CHIMENEA',
                ]),
            ],
            [
                'key' => 'bano_auxiliar',
                'name' => 'BAÑO DE EMERGENCIA O AUXILIAR',
                'enabled' => true,
                'items' => $makeItems($bathItems),
            ],
            [
                'key' => 'hall',
                'name' => 'HALL',
                'enabled' => true,
                'items' => $makeItems([
                    'INTERRUPTORES', 'PLAFONES', 'TOMAS', 'LÁMPARAS',
                    'REJAS', 'PISO', 'TECHOS', 'PAREDES',
                ]),
            ],
            [
                'key' => 'cocina',
                'name' => 'COCINA',
                'enabled' => true,
                'items' => $makeItems([
                    'PUERTA', 'MARCO PUERTA', 'VENTANAS', 'VIDRIOS', 'PISOS',
                    'PAREDES', 'TECHOS', 'TOMAS', 'INTERRUPTORES', 'PLAFONES',
                    'APLIQUES', 'LAVAPLATOS', 'GRIFERÍA', 'ESTUFA Y ASADOR',
                    'HORNO', 'CAMPANA EXTRACTORA',
                    'MUEBLE INFERIOR', ['ENTREPAÑOS', true], ['CAJONES', true], ['PUERTAS', true],
                    'MUEBLE SUPERIOR', ['ENTREPAÑOS', true], ['CAJONES', true], ['PUERTAS', true],
                    'CALENTADOR', 'PLAFONES / LÁMPARAS', 'INTERRUPTORES ADICIONALES',
                ]),
            ],
            [
                'key' => 'alcoba_principal',
                'name' => 'ALCOBA PRINCIPAL',
                'enabled' => true,
                'items' => $makeItems($bedroomItems),
            ],
            [
                'key' => 'bano_alcoba_principal',
                'name' => 'BAÑO ALCOBA PRINCIPAL',
                'enabled' => true,
                'items' => $makeItems($bathItems),
            ],
            [
                'key' => 'alcoba_2',
                'name' => 'ALCOBA 2',
                'enabled' => true,
                'items' => $makeItems($bedroomItems),
            ],
            [
                'key' => 'alcoba_3',
                'name' => 'ALCOBA 3',
                'enabled' => true,
                'items' => $makeItems($bedroomItems),
            ],
            [
                'key' => 'bano_principal',
                'name' => 'BAÑO PRINCIPAL',
                'enabled' => true,
                'items' => $makeItems($bathItems),
            ],
            [
                'key' => 'patio',
                'name' => 'PATIO / ZONA DE ROPAS',
                'enabled' => true,
                'items' => $makeItems([
                    'PUERTA', 'MARCO PUERTA', 'CERRADURA', 'VENTANA', 'VIDRIOS',
                    'PISOS', 'PAREDES', 'TOMAS', 'INTERRUPTORES',
                    'INSTALACIÓN LAVADORA', 'LAVADERO', 'LLAVE LAVADERO',
                    'REJILLA PISO', 'PLAFONES', 'LÁMPARAS', 'CALENTADOR',
                    'TENDEROS DE ROPA',
                ]),
            ],
            [
                'key' => 'garaje_deposito',
                'name' => 'GARAJE Y/O DEPÓSITO',
                'enabled' => true,
                'items' => $makeItems([
                    'PUERTA', 'MARCO PUERTA', 'CERRADURA', 'VENTANAS', 'VIDRIOS',
                    'PISOS', 'PAREDES', 'TECHOS', 'TOMAS', 'INTERRUPTORES',
                    'PLAFONES', 'LÁMPARAS',
                ]),
            ],
            [
                'key' => 'otros',
                'name' => 'OTROS / ELEMENTOS ADICIONALES',
                'enabled' => true,
                'items' => $makeItems([
                    'AIRE ACONDICIONADO / MINI SPLIT',
                    'BALCÓN / BARANDA / VIDRIO TEMPLADO',
                    'DOMÓTICA / CÁMARAS / ALARMA',
                    'PERSIANAS / BLACKOUT / CORTINAS',
                    'MOBILIARIO / ELECTRODOMÉSTICOS ADICIONALES',
                ]),
            ],
        ];
    }

    /**
     * Servicios públicos y obligaciones con lecturas de medidores (Art. 15 Ley 820 de 2003).
     */
    public static function defaultUtilities(): array
    {
        return [
            ['name' => 'AGUA / ACUEDUCTO Y ALCANTARILLADO', 'account_no' => '', 'initial_reading' => '', 'final_reading' => '', 'status' => 'Al día', 'observations' => ''],
            ['name' => 'ENERGÍA ELÉCTRICA', 'account_no' => '', 'initial_reading' => '', 'final_reading' => '', 'status' => 'Al día', 'observations' => ''],
            ['name' => 'GAS NATURAL DOMICILIARIO', 'account_no' => '', 'initial_reading' => '', 'final_reading' => '', 'status' => 'Al día', 'observations' => ''],
            ['name' => 'TELÉFONO / INTERNET / TV', 'account_no' => '', 'initial_reading' => '', 'final_reading' => '', 'status' => 'No aplica / Al día', 'observations' => ''],
            ['name' => 'ADMINISTRACIÓN PROPIEDAD HORIZONTAL', 'account_no' => '', 'initial_reading' => '', 'final_reading' => '', 'status' => 'Al día', 'observations' => ''],
            ['name' => 'OTRO SERVICIO', 'account_no' => '', 'initial_reading' => '', 'final_reading' => '', 'status' => '', 'observations' => ''],
        ];
    }

    /**
     * Control exacto de llaves, controles y tarjetas de acceso entregados.
     */
    public static function defaultKeys(): array
    {
        return [
            ['name' => 'Juegos de llaves puerta principal', 'qty_initial' => '', 'qty_final' => '', 'observations' => ''],
            ['name' => 'Llaves de alcobas / puertas interiores', 'qty_initial' => '', 'qty_final' => '', 'observations' => ''],
            ['name' => 'Llaves de depósito / buzón / peatonal', 'qty_initial' => '', 'qty_final' => '', 'observations' => ''],
            ['name' => 'Control remoto garaje / portón eléctrico', 'qty_initial' => '', 'qty_final' => '', 'observations' => ''],
            ['name' => 'Tarjetas / Tags de acceso electrónico', 'qty_initial' => '', 'qty_final' => '', 'observations' => ''],
        ];
    }

    /**
     * Cláusula legal actualizada conforme a la legislación inmobiliaria colombiana vigente.
     */
    public static function defaultLegalClause(): string
    {
        return "Las partes expresamente declaran que el inmueble objeto del contrato ha sido entregado materialmente por el ARRENDADOR / PROPIETARIO (o la Agencia Inmobiliaria en su representación) conforme al presente inventario detallado, a la persona delegada por el ARRENDATARIO / RECEPTOR para recibirlo, haciendo parte integral e inseparable del contrato principal.\n\n"
            . "OBLIGACIÓN DE CONSERVACIÓN, RESTITUCIÓN Y MÉRITO EJECUTIVO (Ley 820 de 2003 Arts. 9 y 14 · Código Civil Arts. 1997–2005 · CGP Art. 422): Los arrendatarios se comprometen a conservar y mantener el inmueble y su correspondiente dotación en el mismo estado en que los reciben, salvo el deterioro natural originado por el uso legítimo y adecuado del bien. El arreglo de los daños resultantes del inadecuado uso, negligencia o descuido durante el tiempo de la tenencia, así como la reposición de elementos faltantes, será asumido íntegramente por el arrendatario. Si estos arreglos no se realizaren antes de la restitución, queda el arrendador y/o la agencia inmobiliaria expresamente autorizado para ejecutarlos por cuenta del arrendatario y cobrar ejecutivamente las sumas correspondientes; para este efecto convienen las partes en que el presente inventario firmado, junto con el contrato de arrendamiento y las facturas o cotizaciones de reparación/reposición, prestarán mérito ejecutivo suficiente sin necesidad de requerimiento previo.\n\n"
            . "PLAZO PARA REPORTE DE VICIOS OCULTOS Y SERVICIOS PÚBLICOS (Art. 15 Ley 820/2003): El receptor cuenta con cinco (5) días hábiles contados a partir de la entrega material para reportar por escrito (con evidencia fotográfica) cualquier defecto oculto de funcionamiento en redes hidráulicas, eléctricas o gas no advertido en la inspección inicial. Las partes dejan constancia de las lecturas de medidores y paz y salvo de servicios públicos domiciliarios registrados en este documento.\n\n"
            . "VALIDEZ DE FIRMA ELECTRÓNICA Y PROTECCIÓN DE DATOS (Ley 527 de 1999 · Decreto 2364 de 2012 · CGP Arts. 243–244 · Ley 1581 de 2012): Las partes reconocen plena validez jurídica y probatoria a la suscripción manuscrita o electrónica de esta acta y de sus anexos fotográficos y audiovisuales, y autorizan el tratamiento de sus datos personales para la ejecución y archivo contractual.";
    }

    /**
     * Calcula estadísticas y detecta novedades/deterioros entre entrega inicial y final.
     */
    public static function computeSummary(array $spaces): array
    {
        $enabledSpaces = 0;
        $totalItems = 0;
        $initB = 0;
        $initR = 0;
        $initM = 0;
        $finalB = 0;
        $finalR = 0;
        $finalM = 0;
        $deteriorations = [];

        $rank = ['B' => 3, 'R' => 2, 'M' => 1];

        foreach ($spaces as $sp) {
            if (empty($sp['enabled'])) {
                continue;
            }
            $enabledSpaces++;
            foreach (($sp['items'] ?? []) as $it) {
                $totalItems++;
                $iSt = strtoupper(trim((string) ($it['init_state'] ?? '')));
                $fSt = strtoupper(trim((string) ($it['final_state'] ?? '')));

                if ($iSt === 'B') $initB++;
                elseif ($iSt === 'R') $initR++;
                elseif ($iSt === 'M') $initM++;

                if ($fSt === 'B') $finalB++;
                elseif ($fSt === 'R') $finalR++;
                elseif ($fSt === 'M') $finalM++;

                if (isset($rank[$iSt]) && isset($rank[$fSt]) && $rank[$fSt] < $rank[$iSt]) {
                    $deteriorations[] = [
                        'space' => $sp['name'] ?? '',
                        'item' => $it['name'] ?? '',
                        'from' => $iSt,
                        'to' => $fSt,
                        'obs' => $it['final_obs'] ?? '',
                    ];
                }
            }
        }

        return [
            'enabled_spaces' => $enabledSpaces,
            'total_items' => $totalItems,
            'init_b' => $initB,
            'init_r' => $initR,
            'init_m' => $initM,
            'final_b' => $finalB,
            'final_r' => $finalR,
            'final_m' => $finalM,
            'deteriorations' => $deteriorations,
        ];
    }
}
