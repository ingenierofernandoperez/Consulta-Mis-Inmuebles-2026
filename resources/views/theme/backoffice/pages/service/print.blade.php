<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Portafolio Legal de Servicios — Consulta Mis Inmuebles S.A.S.</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #0f172a; margin: 24px; line-height: 1.5; }
        .hdr { display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #1b5e20; padding-bottom: 12px; margin-bottom: 20px; }
        .hdr h1 { margin: 0; font-size: 20px; color: #14532d; }
        .item { border: 1px solid #cbd5e1; border-radius: 10px; padding: 14px 16px; margin-bottom: 16px; page-break-inside: avoid; }
        .item h2 { margin: 0 0 6px; font-size: 16px; color: #1b5e20; }
        .badge { display: inline-block; background: #0f172a; color: #fde047; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; margin-bottom: 6px; }
        .laws { margin: 8px 0 0; padding-left: 18px; font-size: 12px; }
        .no-print { margin-bottom: 16px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" style="background:#1b5e20;color:#fff;border:none;padding:9px 18px;border-radius:8px;font-weight:700;cursor:pointer;">🖨 Imprimir / Guardar PDF</button>
    </div>
    <div class="hdr">
        <div>
            <h1>Portafolio Oficial de Servicios Inmobiliarios y Marco Legal</h1>
            <div style="font-size:12px;color:#475569;">Consulta Mis Inmuebles S.A.S. · NIT 901.575.056-8 · WhatsApp +57 320 305 2255</div>
        </div>
        <div style="font-size:12px;color:#475569;">Generado: {{ date('d/m/Y') }}</div>
    </div>
    @foreach($services as $srv)
        @php $p = $srv->legalProfile(); @endphp
        <div class="item">
            <span class="badge">{{ $p['badge'] }}</span>
            <h2>{{ $srv->name }}</h2>
            <div style="font-size:12.5px;color:#334155;margin-bottom:6px;">{{ $p['subtitle'] }}</div>
            <div style="font-size:11.5px;color:#475569;">
                <strong>Cobertura:</strong> {{ $p['coverage'] }} ·
                <strong>Tiempo estimado:</strong> {{ $p['estimated_time'] }} ·
                <strong>Tarifa:</strong> {{ $srv->sale_price() }} ({{ $p['price_note'] }})
            </div>
            @if(!empty($p['legal_framework']))
                <ul class="laws">
                    @foreach($p['legal_framework'] as $l)
                        <li><strong>{{ $l['law'] }}:</strong> {{ $l['title'] }} — {{ $l['summary'] }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endforeach
</body>
</html>
