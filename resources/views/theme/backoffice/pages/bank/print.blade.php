<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Directorio de Bancos y Billeteras de Colombia — Consulta Mis Inmuebles S.A.S.</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #0f172a; margin: 24px; line-height: 1.45; }
        .hdr { display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #1b5e20; padding-bottom: 10px; margin-bottom: 18px; }
        .hdr h1 { margin: 0; font-size: 19px; color: #14532d; }
        table { width: 100%; border-collapse: collapse; font-size: 12.5px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; }
        th { background: #14532d; color: #fff; }
        tr:nth-child(even) td { background: #f8fafc; }
        .no-print { margin-bottom: 14px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" style="background:#1b5e20;color:#fff;border:none;padding:9px 18px;border-radius:8px;font-weight:700;cursor:pointer;">🖨 Imprimir / Guardar PDF</button>
    </div>
    <div class="hdr">
        <div>
            <h1>Directorio Oficial de Entidades Bancarias y Billeteras (Colombia)</h1>
            <div style="font-size:12px;color:#475569;">Consulta Mis Inmuebles S.A.S. · NIT 901.575.056-8 · Catálogo ACH / PSE</div>
        </div>
        <div style="font-size:12px;color:#475569;">Fecha: {{ date('d/m/Y') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Entidad</th>
                <th>Tipo</th>
                <th>Código ACH / PSE</th>
                <th>Sitio Web</th>
                <th>Descripción</th>
            </tr>
        </thead>
        <tbody>
            @foreach($banks as $idx => $b)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td><strong>{{ $b->name }}</strong></td>
                    <td>{{ $b->entity_type ?: 'Banco' }}</td>
                    <td>{{ $b->code ?: '—' }}</td>
                    <td>{{ $b->website ?: '—' }}</td>
                    <td>{{ $b->description ?: '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if(isset($accountTypes) && $accountTypes->isNotEmpty())
        <p style="margin-top:16px;font-size:12px;color:#334155;">
            <strong>Tipos de Cuenta Bancaria Activos:</strong> {{ $accountTypes->pluck('name')->implode(' · ') }}.
        </p>
    @endif
</body>
</html>
