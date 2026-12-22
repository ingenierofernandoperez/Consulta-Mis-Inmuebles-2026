<?php

namespace App\Services;

use App\Models\Index;
use App\Models\Property;
use Carbon\Carbon;

class VisitScheduleService
{
    /** Duración estándar de cada visita a un inmueble (en minutos). */
    public const VISIT_DURATION_MINUTES = 60;

    /** Horario comercial sugerido para proponer franjas disponibles. */
    private const BUSINESS_START_HOUR = 8;
    private const BUSINESS_END_HOUR = 17; // Última cita inicia a las 5:00 PM (termina 6:00 PM)

    /**
     * Evalúa si una fecha y hora están disponibles para visitar un inmueble:
     * - Si se cruza (traslape de 60 min) con una visita agendada en OTRO inmueble => CONFLICTO (bloqueado).
     * - Si coincide con una visita agendada en el MISMO inmueble => PERMITIDO a la misma hora (visita compartida).
     * - Devuelve además franjas libres sugeridas y horarios existentes del mismo inmueble en esa fecha.
     */
    public static function checkAvailability(Property $property, string $date, string $time): array
    {
        $date = trim($date);
        $timeNorm = self::normalizeTime($time);

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || $timeNorm === null) {
            return [
                'available' => false,
                'status' => 'invalid',
                'message' => 'Por favor selecciona una fecha y hora válidas para verificar disponibilidad.',
                'date' => $date,
                'time' => $time,
                'same_property_slots' => [],
                'busy_other_slots' => [],
                'suggested_slots' => [],
            ];
        }

        try {
            $reqStart = Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $timeNorm);
        } catch (\Throwable $e) {
            return [
                'available' => false,
                'status' => 'invalid',
                'message' => 'Formato de fecha u hora no válido.',
                'date' => $date,
                'time' => $timeNorm,
                'same_property_slots' => [],
                'busy_other_slots' => [],
                'suggested_slots' => [],
            ];
        }

        if ($reqStart->lt(Carbon::today())) {
            return [
                'available' => false,
                'status' => 'past_date',
                'message' => 'No es posible agendar visitas en fechas pasadas. Elige una fecha vigente.',
                'date' => $date,
                'time' => $timeNorm,
                'same_property_slots' => [],
                'busy_other_slots' => [],
                'suggested_slots' => [],
            ];
        }

        $reqEnd = $reqStart->copy()->addMinutes(self::VISIT_DURATION_MINUTES);

        // Consultar todas las citas activas agendadas para ese día en la base de datos
        $visits = Index::query()
            ->select('id', 'property_id', 'agent_id', 'date', 'time', 'active')
            ->where(function ($q) use ($date) {
                $q->where('date', $date)->orWhere('date', 'like', $date . '%');
            })
            ->whereNotNull('property_id')
            ->whereNotNull('time')
            ->where('time', '!=', '')
            ->where(function ($q) {
                $q->whereNull('active')->orWhere('active', '!=', 'No');
            })
            ->get();

        $samePropertyTimes = [];
        $busyOtherIntervals = [];
        $conflictWindow = null;
        $exactSamePropertyMatch = false;
        $overlapSamePropertyHour = null;

        foreach ($visits as $visit) {
            $vTime = self::normalizeTime((string) $visit->time);
            if ($vTime === null) {
                continue;
            }
            try {
                $vStart = Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $vTime);
            } catch (\Throwable $e) {
                continue;
            }
            $vEnd = $vStart->copy()->addMinutes(self::VISIT_DURATION_MINUTES);
            $overlaps = $reqStart->lt($vEnd) && $vStart->lt($reqEnd);

            if ((int) $visit->property_id === (int) $property->id) {
                $samePropertyTimes[$vTime] = true;
                if ($vTime === $timeNorm) {
                    $exactSamePropertyMatch = true;
                } elseif ($overlaps && $overlapSamePropertyHour === null) {
                    $overlapSamePropertyHour = $vTime;
                }
            } else {
                $busyOtherIntervals[] = [
                    'start_dt' => $vStart,
                    'end_dt' => $vEnd,
                    'start' => $vStart->format('H:i'),
                    'end' => $vEnd->format('H:i'),
                    'label' => self::format12h($vStart) . ' – ' . self::format12h($vEnd),
                ];
                if ($overlaps && $conflictWindow === null) {
                    $conflictWindow = self::format12h($vStart) . ' – ' . self::format12h($vEnd);
                }
            }
        }

        // Consultar eventos externos si el administrador configuró un feed ICS de Google Calendar en .env
        $externalBusy = self::fetchExternalIcsIntervals($date, (string) ($property->code ?? ''));
        foreach ($externalBusy as $ext) {
            if ($ext['same_property']) {
                $samePropertyTimes[$ext['start']] = true;
                if ($ext['start'] === $timeNorm) {
                    $exactSamePropertyMatch = true;
                }
            } else {
                $busyOtherIntervals[] = $ext;
                if ($reqStart->lt($ext['end_dt']) && $ext['start_dt']->lt($reqEnd) && $conflictWindow === null) {
                    $conflictWindow = $ext['label'];
                }
            }
        }

        $samePropertyList = array_keys($samePropertyTimes);
        sort($samePropertyList);

        // Construir horarios sugeridos libres (08:00 a 17:00) que NO se crucen con ningún otro inmueble
        $suggestedSlots = [];
        for ($h = self::BUSINESS_START_HOUR; $h <= self::BUSINESS_END_HOUR; $h++) {
            $slotTime = sprintf('%02d:00', $h);
            $sStart = Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $slotTime);
            $sEnd = $sStart->copy()->addMinutes(self::VISIT_DURATION_MINUTES);

            $clashesOther = false;
            foreach ($busyOtherIntervals as $b) {
                if ($sStart->lt($b['end_dt']) && $b['start_dt']->lt($sEnd)) {
                    $clashesOther = true;
                    break;
                }
            }
            if (!$clashesOther) {
                $suggestedSlots[] = [
                    'time' => $slotTime,
                    'label' => self::format12h($sStart),
                    'same_property' => isset($samePropertyTimes[$slotTime]),
                ];
            }
        }

        // Incluir también cualquier hora exacta (ej. 10:30) ya agendada en el MISMO inmueble si no choca con otro
        foreach ($samePropertyList as $spTime) {
            if (!preg_match('/:00$/', $spTime)) {
                $sStart = Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $spTime);
                $sEnd = $sStart->copy()->addMinutes(self::VISIT_DURATION_MINUTES);
                $clashesOther = false;
                foreach ($busyOtherIntervals as $b) {
                    if ($sStart->lt($b['end_dt']) && $b['start_dt']->lt($sEnd)) {
                        $clashesOther = true;
                        break;
                    }
                }
                if (!$clashesOther) {
                    $suggestedSlots[] = [
                        'time' => $spTime,
                        'label' => self::format12h($sStart),
                        'same_property' => true,
                    ];
                }
            }
        }
        usort($suggestedSlots, fn($a, $b) => strcmp($a['time'], $b['time']));

        $busyPublic = array_map(fn($b) => [
            'start' => $b['start'],
            'end' => $b['end'],
            'label' => $b['label'],
        ], $busyOtherIntervals);

        // Regla 1: Conflicto estricto con OTRO inmueble -> NO permitir agendar ni abrir Google Calendar
        if ($conflictWindow !== null) {
            return [
                'available' => false,
                'status' => 'conflict_other_property',
                'message' => 'Este horario se cruza con otra visita ya programada en otro inmueble (' . $conflictWindow . '). Por favor selecciona una franja libre.',
                'conflict_window' => $conflictWindow,
                'date' => $date,
                'time' => $timeNorm,
                'same_property_slots' => array_map(fn($t) => [
                    'time' => $t,
                    'label' => self::format12h(Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $t)),
                ], $samePropertyList),
                'busy_other_slots' => $busyPublic,
                'suggested_slots' => $suggestedSlots,
            ];
        }

        // Regla 2: Mismo inmueble a la misma hora -> PERMITIDO (visita compartida)
        if ($exactSamePropertyMatch) {
            return [
                'available' => true,
                'status' => 'shared_same_property',
                'message' => '¡Horario disponible! Ya existe una visita agendada para este mismo inmueble a las ' . self::format12h($reqStart) . '; puedes sumarte exactamente a la misma hora.',
                'date' => $date,
                'time' => $timeNorm,
                'same_property_slots' => array_map(fn($t) => [
                    'time' => $t,
                    'label' => self::format12h(Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $t)),
                ], $samePropertyList),
                'busy_other_slots' => $busyPublic,
                'suggested_slots' => $suggestedSlots,
            ];
        }

        // Regla 3: Mismo inmueble con hora cercana (ej. 10:30 cuando ya hay 10:00) -> PERMITIDO sugiriendo unificar a la misma hora
        if ($overlapSamePropertyHour !== null) {
            $spLabel = self::format12h(Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $overlapSamePropertyHour));
            return [
                'available' => true,
                'status' => 'suggest_same_property_hour',
                'recommended_time' => $overlapSamePropertyHour,
                'recommended_label' => $spLabel,
                'message' => 'Horario libre. Nota: este mismo inmueble ya tiene una visita agendada a las ' . $spLabel . ' — si lo prefieres, puedes unificarte a esa misma hora con un clic.',
                'date' => $date,
                'time' => $timeNorm,
                'same_property_slots' => array_map(fn($t) => [
                    'time' => $t,
                    'label' => self::format12h(Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $t)),
                ], $samePropertyList),
                'busy_other_slots' => $busyPublic,
                'suggested_slots' => $suggestedSlots,
            ];
        }

        // Regla 4: Horario completamente disponible sin cruces
        return [
            'available' => true,
            'status' => 'available',
            'message' => '¡Horario disponible! Sin cruces con otras visitas para el ' . $reqStart->format('d/m/Y') . ' a las ' . self::format12h($reqStart) . '.',
            'date' => $date,
            'time' => $timeNorm,
            'same_property_slots' => array_map(fn($t) => [
                'time' => $t,
                'label' => self::format12h(Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $t)),
            ], $samePropertyList),
            'busy_other_slots' => $busyPublic,
            'suggested_slots' => $suggestedSlots,
        ];
    }

    /**
     * Construye el enlace oficial de Google Calendar para una visita confirmada.
     */
    public static function buildGoogleCalendarUrl(Property $property, string $date, string $time): ?string
    {
        $timeNorm = self::normalizeTime($time);
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || $timeNorm === null) {
            return null;
        }
        try {
            $start = Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $timeNorm);
            $end = $start->copy()->addMinutes(self::VISIT_DURATION_MINUTES);
        } catch (\Throwable $e) {
            return null;
        }

        $propUrl = preg_replace('/^http:\/\//i', 'https://', url('detalle-de-inmueble', $property));
        $agentName = optional($property->agent)->fullname ?? 'Asesor Consulta Mis Inmuebles';
        $nb = method_exists($property, 'resolvedNeighborhood') ? $property->resolvedNeighborhood() : $property->neighborhood;
        $loc = implode(', ', array_filter([
            optional($nb)->neighborhood_name,
            optional($property->city)->city_name,
            optional($property->state)->state_name,
        ]));

        $params = [
            'action' => 'TEMPLATE',
            'text' => 'Visita a Inmueble Cód. ' . $property->code . ': ' . $property->title,
            'dates' => $start->format('Ymd\THis') . '/' . $end->format('Ymd\THis'),
            'ctz' => 'America/Bogota',
            'details' => "Inmueble Código: {$property->code}\nAgente: {$agentName}\nWhatsApp: +57 320 305 2255\nEnlace: {$propUrl}",
            'location' => $loc ?: 'Ibagué, Tolima',
        ];

        return 'https://calendar.google.com/calendar/render?' . http_build_query($params);
    }

    public static function normalizeTime(?string $time): ?string
    {
        $t = trim((string) ($time ?? ''));
        if ($t === '') {
            return null;
        }
        if (preg_match('/^(\d{1,2}):(\d{2})(?::\d{2})?$/', $t, $m)) {
            $hh = (int) $m[1];
            $mm = (int) $m[2];
            if ($hh >= 0 && $hh <= 23 && $mm >= 0 && $mm <= 59) {
                return sprintf('%02d:%02d', $hh, $mm);
            }
        }
        try {
            return Carbon::parse($t)->format('H:i');
        } catch (\Throwable $e) {
            return null;
        }
    }

    private static function format12h(Carbon $dt): string
    {
        return $dt->format('g:i A');
    }

    /**
     * Opcional: si se configura GOOGLE_CALENDAR_ICS_URL en .env, lee eventos del día desde el feed ICS de Google Calendar.
     */
    private static function fetchExternalIcsIntervals(string $date, string $propertyCode): array
    {
        $icsUrl = trim((string) env('GOOGLE_CALENDAR_ICS_URL', ''));
        if ($icsUrl === '' || !filter_var($icsUrl, FILTER_VALIDATE_URL)) {
            return [];
        }

        try {
            $raw = \Cache::remember('cmi_gcal_ics_feed', 180, function () use ($icsUrl) {
                $ch = curl_init($icsUrl);
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_TIMEOUT => 5,
                    CURLOPT_CONNECTTIMEOUT => 3,
                    CURLOPT_SSL_VERIFYPEER => false,
                ]);
                $body = curl_exec($ch);
                $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);
                return ($code === 200 && is_string($body)) ? $body : '';
            });
            if ($raw === '') {
                return [];
            }

            $raw = preg_replace("/\r?\n[ \t]/", '', $raw);
            $tz = 'America/Bogota';
            $results = [];
            preg_match_all('/BEGIN:VEVENT(.*?)END:VEVENT/s', $raw, $events);
            foreach ($events[1] ?? [] as $ev) {
                if (!preg_match('/DTSTART([^:]*):(\d{8})T(\d{4})(\d{2})?(Z)?/i', $ev, $ms)) {
                    continue;
                }
                $isUtc = !empty($ms[5]);
                $sRaw = $ms[2] . $ms[3] . ($ms[4] ?: '00');
                $sDt = $isUtc
                    ? Carbon::createFromFormat('YmdHis', $sRaw, 'UTC')->setTimezone($tz)
                    : Carbon::createFromFormat('YmdHis', $sRaw, $tz);

                if ($sDt->format('Y-m-d') !== $date) {
                    continue;
                }

                if (preg_match('/DTEND([^:]*):(\d{8})T(\d{4})(\d{2})?(Z)?/i', $ev, $me)) {
                    $eUtc = !empty($me[5]);
                    $eRaw = $me[2] . $me[3] . ($me[4] ?: '00');
                    $eDt = $eUtc
                        ? Carbon::createFromFormat('YmdHis', $eRaw, 'UTC')->setTimezone($tz)
                        : Carbon::createFromFormat('YmdHis', $eRaw, $tz);
                    if ($eDt->lte($sDt)) {
                        $eDt = $sDt->copy()->addMinutes(self::VISIT_DURATION_MINUTES);
                    }
                } else {
                    $eDt = $sDt->copy()->addMinutes(self::VISIT_DURATION_MINUTES);
                }

                // Normalizar sin tz para comparar consistentemente con Carbon local
                $sLocal = Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $sDt->format('H:i'));
                $eLocal = Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $eDt->format('H:i'));
                if ($eLocal->lte($sLocal)) {
                    $eLocal = $sLocal->copy()->addMinutes(self::VISIT_DURATION_MINUTES);
                }

                $sameProp = false;
                if ($propertyCode !== '' && preg_match('/(C[oó]d\.?\s*|C[oó]digo[^0-9A-Za-z]{1,4})' . preg_quote($propertyCode, '/') . '\b/iu', $ev)) {
                    $sameProp = true;
                }

                $results[] = [
                    'start_dt' => $sLocal,
                    'end_dt' => $eLocal,
                    'start' => $sLocal->format('H:i'),
                    'end' => $eLocal->format('H:i'),
                    'label' => self::format12h($sLocal) . ' – ' . self::format12h($eLocal),
                    'same_property' => $sameProp,
                ];
            }
            return $results;
        } catch (\Throwable $e) {
            return [];
        }
    }
}
