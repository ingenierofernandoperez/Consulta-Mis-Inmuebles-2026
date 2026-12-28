<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Listado de Inmuebles - {{ config('app.name') }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #1e293b; font-size: 11px; margin: 16px; }
        .hdr { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #2e7d32; padding-bottom: 10px; margin-bottom: 14px; }
        .hdr h2 { margin: 0; color: #1b5e20; font-size: 16px; }
        .hdr small { color: #64748b; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #2e7d32; color: #ffffff; text-align: left; padding: 6px 8px; font-size: 10px; }
        td { border-bottom: 1px solid #e2e8f0; padding: 6px 8px; vertical-align: top; }
        tr:nth-child(even) td { background: #f8fafc; }
        .no-print { margin-bottom: 12px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    @if(empty($isPdf))
        <div class="no-print">
            <button onclick="window.print()" style="background:#2e7d32;color:#fff;border:none;padding:8px 16px;border-radius:6px;cursor:pointer;font-weight:bold;">Imprimir</button>
            <button onclick="window.close()" style="background:#e2e8f0;color:#1e293b;border:none;padding:8px 14px;border-radius:6px;cursor:pointer;margin-left:6px;">Cerrar</button>
        </div>
    @endif

    <div class="hdr">
        <div>
            <h2>{{ optional($cmi)->name ?? config('app.name') }} — Listado de Inmuebles</h2>
            <small>Generado el {{ now()->format('d/m/Y h:i A') }} | Total registros: {{ $properties->count() }}</small>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Título</th>
                <th>Estado</th>
                <th>Categoría</th>
                <th>Ciudad</th>
                <th>Precio Venta</th>
                <th>Precio Arriendo</th>
                <th>Agente(s) a Cargo</th>
                <th>Propietario(s) / Arrendatario(s) / Deudor(es) (Interno)</th>
                <th>Activo</th>
            </tr>
        </thead>
        <tbody>
            @forelse($properties as $prop)
                @php
                    $prAgents = method_exists($prop, 'resolvedAgentNames') ? $prop->resolvedAgentNames(', ') : (optional($prop->agent)->fullname ?? 'Sin asignar');
                    $prOwners = method_exists($prop, 'resolvedOwners') ? $prop->resolvedOwners()->map(fn($u) => trim((string) ($u->fullname ?: $u->name)))->filter()->implode(', ') : '';
                    $prTenants = method_exists($prop, 'resolvedTenants') ? $prop->resolvedTenants()->map(fn($u) => trim((string) ($u->fullname ?: $u->name)))->filter()->implode(', ') : '';
                    $prDebtors = method_exists($prop, 'resolvedDebtors') ? $prop->resolvedDebtors()->map(fn($u) => trim((string) ($u->fullname ?: $u->name)))->filter()->implode(', ') : '';
                @endphp
                <tr>
                    <td><strong>{{ $prop->code }}</strong></td>
                    <td>{{ $prop->title }}</td>
                    <td>{{ optional($prop->status)->name ?? '-' }}</td>
                    <td>{{ optional($prop->category)->name ?? '-' }}</td>
                    <td>{{ optional($prop->city)->city_name ?? '-' }}</td>
                    <td>{{ $prop->sale_price ? '$ ' . $prop->money_sale_price() : '-' }}</td>
                    <td>{{ $prop->rental_price ? '$ ' . $prop->money_rental_price() : '-' }}</td>
                    <td><strong>{{ $prAgents }}</strong></td>
                    <td style="font-size:9.5px;line-height:1.35;">
                        @if($prOwners !== '')<div><strong>Prop.:</strong> {{ $prOwners }}</div>@endif
                        @if($prTenants !== '')<div><strong>Arrend.:</strong> {{ $prTenants }}</div>@endif
                        @if($prDebtors !== '')<div><strong>Deud.:</strong> {{ $prDebtors }}</div>@endif
                        @if($prOwners === '' && $prTenants === '' && $prDebtors === '')<span style="color:#94a3b8;">—</span>@endif
                    </td>
                    <td>{{ $prop->active ?? 'Si' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align:center;color:#64748b;">No hay inmuebles registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
