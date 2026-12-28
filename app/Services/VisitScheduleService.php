<?php

namespace App\Services;

use App\Models\AgendaAppointment;
use App\Models\Index;
use App\Models\Property;
use App\Models\Service;
use App\Support\AppraisalContact;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;

class VisitScheduleService
{
    /** Duración estándar de cada visita o cita (en minutos). */
    public const VISIT_DURATION_MINUTES = 60;

    /** Horario comercial sugerido para proponer franjas disponibles. */
    private const BUSINESS_START_HOUR = 8;
    private const BUSINESS_END_HOUR = 17; // Última cita inicia a las 5:00 PM (termina 6:00 PM)

    /**
     * Evalúa disponibilidad para visitar un inmueble concreto:
     * - Si se cruza con una visita de OTRO inmueble o con una cita en oficina / otro lugar => CONFLICTO (bloqueado).
     * - Si coincide con una visita agendada en el MISMO inmueble => PERMITIDO a la misma hora (visita compartida).
     */
    public static function checkAvailability(
        Property $property,
        string $date,
        string $time,
        int $durationMinutes = self::VISIT_DURATION_MINUTES,
        ?int $ignoreAppointmentId = null,
        ?int $ignoreIndexId = null
    ): array {
        return self::checkGeneralAvailability($property, $date, $time, $durationMinutes, $ignoreAppointmentId, $ignoreIndexId);
    }

    /**
     * Evalúa disponibilidad tanto para visitas a inmuebles como para citas en oficina,
     * inspecciones de avalúos, reuniones virtuales u otro lugar.
     * Consulta unificada: tabla `appointments` + tabla `indexes` (sin duplicar) + feed ICS opcional.
     */
    public static function checkGeneralAvailability(
        ?Property $property,
        string $date,
        string $time,
        int $durationMinutes = self::VISIT_DURATION_MINUTES,
        ?int $ignoreAppointmentId = null,
        ?int $ignoreIndexId = null
    ): array {
        $date = trim($date);
        $timeNorm = self::normalizeTime($time);
        $duration = max(15, min(240, $durationMinutes ?: self::VISIT_DURATION_MINUTES));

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
                'message' => 'No es posible agendar citas en fechas pasadas. Elige una fecha vigente.',
                'date' => $date,
                'time' => $timeNorm,
                'same_property_slots' => [],
                'busy_other_slots' => [],
                'suggested_slots' => [],
            ];
        }

        $reqEnd = $reqStart->copy()->addMinutes($duration);

        $samePropertyTimes = [];
        $busyOtherIntervals = [];
        $conflictWindow = null;
        $conflictKind = 'otro inmueble';
        $exactSamePropertyMatch = false;
        $overlapSamePropertyHour = null;
        $coveredIndexIds = [];

        // 1. Consultar citas activas en el calendario oficial (`cmi_appointments`)
        try {
            AgendaAppointment::ensureSchemaReady();
            if (Schema::hasTable('cmi_appointments')) {
                $apps = AgendaAppointment::query()
                    ->select('id', 'property_id', 'appointment_type', 'location_type', 'appointment_date', 'start_time', 'end_time', 'duration_minutes', 'status', 'index_id', 'active')
                    ->whereDate('appointment_date', $date)
                    ->whereNotIn('status', ['cancelada'])
                    ->where(function ($q) {
                        $q->whereNull('active')->orWhere('active', '!=', 'No');
                    })
                    ->when($ignoreAppointmentId, function ($q) use ($ignoreAppointmentId) {
                        $q->where('id', '!=', $ignoreAppointmentId);
                    })
                    ->get();

                foreach ($apps as $app) {
                    if ($app->index_id) {
                        $coveredIndexIds[(int) $app->index_id] = true;
                    }
                    $vTime = self::normalizeTime((string) $app->start_time);
                    if ($vTime === null) {
                        continue;
                    }
                    try {
                        $vStart = Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $vTime);
                    } catch (\Throwable $e) {
                        continue;
                    }
                    $vDur = max(15, (int) ($app->duration_minutes ?: self::VISIT_DURATION_MINUTES));
                    $vEnd = $vStart->copy()->addMinutes($vDur);
                    if (!empty($app->end_time)) {
                        $eNorm = self::normalizeTime((string) $app->end_time);
                        if ($eNorm) {
                            $parsedEnd = Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $eNorm);
                            if ($parsedEnd->gt($vStart)) {
                                $vEnd = $parsedEnd;
                            }
                        }
                    }

                    $overlaps = $reqStart->lt($vEnd) && $vStart->lt($reqEnd);
                    $isSameProperty = $property && $app->property_id && ((int) $app->property_id === (int) $property->id);

                    if ($isSameProperty) {
                        $samePropertyTimes[$vTime] = true;
                        if ($vTime === $timeNorm) {
                            $exactSamePropertyMatch = true;
                        } elseif ($overlaps && $overlapSamePropertyHour === null) {
                            $overlapSamePropertyHour = $vTime;
                        }
                    } else {
                        $kindLabel = $app->property_id
                            ? 'otro inmueble'
                            : (($app->location_type === 'oficina') ? 'cita en oficina' : 'otra cita agendada');
                        $busyOtherIntervals[] = [
                            'start_dt' => $vStart,
                            'end_dt' => $vEnd,
                            'start' => $vStart->format('H:i'),
                            'end' => $vEnd->format('H:i'),
                            'label' => self::format12h($vStart) . ' – ' . self::format12h($vEnd),
                            'kind' => $kindLabel,
                        ];
                        if ($overlaps && $conflictWindow === null) {
                            $conflictWindow = self::format12h($vStart) . ' – ' . self::format12h($vEnd);
                            $conflictKind = $kindLabel;
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            // continuar con `indexes`
        }

        // 2. Consultar citas registradas en `indexes` (solo las no reflejadas aún en `appointments`)
        try {
            $visits = Index::query()
                ->select('id', 'property_id', 'service_id', 'agent_id', 'date', 'time', 'active')
                ->where(function ($q) use ($date) {
                    $q->where('date', $date)->orWhere('date', 'like', $date . '%');
                })
                ->whereNotNull('time')
                ->where('time', '!=', '')
                ->where(function ($q) {
                    $q->whereNull('active')->orWhere('active', '!=', 'No');
                })
                ->when($ignoreIndexId, function ($q) use ($ignoreIndexId) {
                    $q->where('id', '!=', $ignoreIndexId);
                })
                ->get();

            foreach ($visits as $visit) {
                if (isset($coveredIndexIds[(int) $visit->id])) {
                    continue;
                }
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
                $isSameProperty = $property && $visit->property_id && ((int) $visit->property_id === (int) $property->id);

                if ($isSameProperty) {
                    $samePropertyTimes[$vTime] = true;
                    if ($vTime === $timeNorm) {
                        $exactSamePropertyMatch = true;
                    } elseif ($overlaps && $overlapSamePropertyHour === null) {
                        $overlapSamePropertyHour = $vTime;
                    }
                } else {
                    $kindLabel = $visit->property_id ? 'otro inmueble' : 'otra cita agendada';
                    $busyOtherIntervals[] = [
                        'start_dt' => $vStart,
                        'end_dt' => $vEnd,
                        'start' => $vStart->format('H:i'),
                        'end' => $vEnd->format('H:i'),
                        'label' => self::format12h($vStart) . ' – ' . self::format12h($vEnd),
                        'kind' => $kindLabel,
                    ];
                    if ($overlaps && $conflictWindow === null) {
                        $conflictWindow = self::format12h($vStart) . ' – ' . self::format12h($vEnd);
                        $conflictKind = $kindLabel;
                    }
                }
            }
        } catch (\Throwable $e) {
            // no-op
        }

        // 3. Eventos externos de Google Calendar ICS (opcional en .env)
        $externalBusy = self::fetchExternalIcsIntervals($date, (string) ($property ? ($property->code ?? '') : ''));
        foreach ($externalBusy as $ext) {
            if ($property && $ext['same_property']) {
                $samePropertyTimes[$ext['start']] = true;
                if ($ext['start'] === $timeNorm) {
                    $exactSamePropertyMatch = true;
                }
            } else {
                $busyOtherIntervals[] = $ext;
                if ($reqStart->lt($ext['end_dt']) && $ext['start_dt']->lt($reqEnd) && $conflictWindow === null) {
                    $conflictWindow = $ext['label'];
                    $conflictKind = 'evento en Google Calendar';
                }
            }
        }

        $samePropertyList = array_keys($samePropertyTimes);
        sort($samePropertyList);

        // Construir horarios sugeridos libres (08:00 a 17:00) que NO se crucen con ningún otro compromiso
        $suggestedSlots = [];
        for ($h = self::BUSINESS_START_HOUR; $h <= self::BUSINESS_END_HOUR; $h++) {
            $slotTime = sprintf('%02d:00', $h);
            $sStart = Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $slotTime);
            $sEnd = $sStart->copy()->addMinutes($duration);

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

        foreach ($samePropertyList as $spTime) {
            if (!preg_match('/:00$/', $spTime)) {
                $sStart = Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $spTime);
                $sEnd = $sStart->copy()->addMinutes($duration);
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
            'kind' => $b['kind'] ?? 'agenda ocupada',
        ], $busyOtherIntervals);

        // Regla 1: Conflicto estricto con OTRO inmueble / cita en oficina / otro lugar -> BLOQUEADO
        if ($conflictWindow !== null) {
            $msg = $property
                ? ('Este horario se cruza con ' . $conflictKind . ' ya programada (' . $conflictWindow . '). Por favor selecciona una franja libre.')
                : ('Este horario ya está ocupado en nuestra agenda (' . $conflictWindow . ' · ' . $conflictKind . '). Por favor selecciona una franja libre.');
            return [
                'available' => false,
                'status' => 'conflict_other_property',
                'message' => $msg,
                'conflict_window' => $conflictWindow,
                'conflict_kind' => $conflictKind,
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
        if ($property && $exactSamePropertyMatch) {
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

        // Regla 3: Mismo inmueble con hora cercana -> PERMITIDO sugiriendo unificar
        if ($property && $overlapSamePropertyHour !== null) {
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

        // Regla 4: Completamente disponible
        return [
            'available' => true,
            'status' => 'available',
            'message' => '¡Horario disponible! Sin cruces en agenda para el ' . $reqStart->format('d/m/Y') . ' a las ' . self::format12h($reqStart) . '.',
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
     * Construye el enlace oficial de Google Calendar para una visita a inmueble,
     * asociando automáticamente como invitados (`add`) a TODOS los agentes relacionados al inmueble.
     */
    public static function buildGoogleCalendarUrl(Property $property, string $date, string $time, ?string $clientEmail = null): ?string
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

        $propAgents = AgendaAppointment::resolvePropertyAgents($property);
        $agentLabels = [];
        $guestEmails = [];
        foreach ($propAgents as $ag) {
            $aName = trim((string) ($ag->fullname ?: $ag->name));
            $aPhone = trim((string) ($ag->phone ?? ''));
            if ($aName !== '') {
                $agentLabels[] = $aName . ($aPhone !== '' ? (' (' . $aPhone . ')') : '');
            }
            $aEmail = trim((string) ($ag->email ?? ''));
            if ($aEmail !== '' && filter_var($aEmail, FILTER_VALIDATE_EMAIL)) {
                $guestEmails[] = strtolower($aEmail);
            }
        }
        if (empty($agentLabels)) {
            $agentLabels[] = optional($property->agent)->fullname ?? 'Asesor Consulta Mis Inmuebles';
            $agEm = trim((string) (optional($property->agent)->email ?? ''));
            if ($agEm !== '' && filter_var($agEm, FILTER_VALIDATE_EMAIL)) {
                $guestEmails[] = strtolower($agEm);
            }
        }
        $clientEmail = trim((string) ($clientEmail ?? ''));
        if ($clientEmail !== '' && filter_var($clientEmail, FILTER_VALIDATE_EMAIL)) {
            $guestEmails[] = strtolower($clientEmail);
        }
        $guestEmails = array_values(array_unique($guestEmails));

        $nb = method_exists($property, 'resolvedNeighborhood') ? $property->resolvedNeighborhood() : $property->neighborhood;
        $loc = implode(', ', array_filter([
            $property->address,
            optional($nb)->neighborhood_name,
            optional($property->city)->city_name,
            optional($property->state)->state_name,
        ]));

        $params = [
            'action' => 'TEMPLATE',
            'text' => 'Visita a Inmueble Cód. ' . $property->code . ': ' . $property->title,
            'dates' => $start->format('Ymd\THis') . '/' . $end->format('Ymd\THis'),
            'ctz' => 'America/Bogota',
            'details' => "Inmueble Código: {$property->code}\nAgente(s) a cargo: " . implode(' · ', $agentLabels) . "\nWhatsApp Inmobiliaria: +57 320 305 2255\nEnlace: {$propUrl}",
            'location' => $loc ?: 'Ibagué, Tolima',
        ];
        if (!empty($guestEmails)) {
            $params['add'] = implode(',', $guestEmails);
        }

        return 'https://calendar.google.com/calendar/render?' . http_build_query($params);
    }

    /**
     * Construye el enlace de Google Calendar para citas en oficina, servicios, avalúos u otro lugar.
     */
    public static function buildGeneralGoogleCalendarUrl(
        string $title,
        string $date,
        string $time,
        string $location = '',
        ?Service $service = null,
        int $durationMinutes = self::VISIT_DURATION_MINUTES
    ): ?string {
        $timeNorm = self::normalizeTime($time);
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || $timeNorm === null) {
            return null;
        }
        try {
            $start = Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $timeNorm);
            $end = $start->copy()->addMinutes(max(15, $durationMinutes));
        } catch (\Throwable $e) {
            return null;
        }

        $ch = AppraisalContact::resolveChannels($service ?: $title);
        $loc = trim($location) !== '' ? trim($location) : AgendaAppointment::defaultOfficeAddress();
        $detailsLines = [
            $ch['brand'],
            $service ? ('Servicio: ' . $service->name) : 'Asesoría Inmobiliaria y Jurídica',
            'WhatsApp: ' . $ch['whatsapp_display'],
            'Correo: ' . $ch['email'],
            'Web: ' . $ch['website_url'],
        ];

        $params = [
            'action' => 'TEMPLATE',
            'text' => $title,
            'dates' => $start->format('Ymd\THis') . '/' . $end->format('Ymd\THis'),
            'ctz' => 'America/Bogota',
            'details' => implode("\n", $detailsLines),
            'location' => $loc,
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

    private static function fetchExternalIcsIntervals(string $date, string $propertyCode): array
    {
        $icsUrl = \App\Support\GoogleCalendarConfig::getIcsUrl();
        if ($icsUrl === '') {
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
                    'kind' => 'evento en Google Calendar',
                    'same_property' => $sameProp,
                ];
            }
            return $results;
        } catch (\Throwable $e) {
            return [];
        }
    }
}
