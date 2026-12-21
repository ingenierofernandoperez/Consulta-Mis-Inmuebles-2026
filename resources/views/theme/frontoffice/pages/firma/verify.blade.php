<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Verificación de Firma Electrónica · {{ $code }} · Consulta Mis Inmuebles S.A.S.</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin:0; background:#f1f5f9; color:#0f172a; font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Arial,sans-serif; }
        .vf-top { background:linear-gradient(90deg,#091712,#14532d); color:#fff; padding:16px 24px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; }
        .vf-wrap { max-width:860px; margin:28px auto 48px; padding:0 16px; }
        .vf-card { background:#fff; border:1px solid #e2e8f0; border-radius:18px; padding:26px 28px; box-shadow:0 10px 30px rgba(15,23,42,.08); }
        .vf-badge { display:inline-flex; align-items:center; gap:7px; padding:7px 14px; border-radius:999px; font-size:13px; font-weight:800; }
        .vf-tbl { width:100%; border-collapse:collapse; margin-top:14px; font-size:13px; }
        .vf-tbl th { background:#f0fdf4; color:#14532d; font-weight:800; padding:9px 10px; border:1px solid #d1fae5; text-align:left; }
        .vf-tbl td { padding:9px 10px; border:1px solid #e2e8f0; }
    </style>
</head>
<body>
<div class="vf-top">
    <div style="display:flex;align-items:center;gap:12px;">
        <img src="{{ asset('assets/logo.png') }}" alt="Consulta Mis Inmuebles" style="height:40px;background:#fff;border-radius:8px;padding:3px;">
        <div>
            <div style="font-weight:900;font-size:15.5px;">CONSULTA MIS INMUEBLES S.A.S.</div>
            <div style="font-size:11.5px;color:#bbf7d0;">Portal Público de Verificación de Autenticidad Documental (Ley 527 de 1999)</div>
        </div>
    </div>
    <a href="{{ url('/') }}" style="color:#fff;text-decoration:none;font-weight:700;font-size:13px;">Ir al Sitio Web</a>
</div>

<div class="vf-wrap">
    <div class="vf-card">
        @if(!$envelope)
            <div style="text-align:center;padding:24px 10px;">
                <i class="material-icons" style="font-size:58px;color:#dc2626;">error_outline</i>
                <h2 style="margin:10px 0 6px;color:#991b1b;">Documento No Encontrado</h2>
                <p style="color:#475569;margin:0;">
                    No existe ningún sobre de firma electrónica registrado con el código <strong>{{ $code }}</strong> en Consulta Mis Inmuebles S.A.S.
                </p>
            </div>
        @else
            @php
                $st = $envelope->statusMeta();
                $isComplete = $envelope->status === 'completado';
            @endphp
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;padding-bottom:16px;border-bottom:1px solid #f1f5f9;">
                <div>
                    <div style="font-family:monospace;font-size:13px;font-weight:800;color:#15803d;">RADICADO {{ $envelope->code }}</div>
                    <h2 style="margin:4px 0 0;font-size:20px;color:#0f291e;">{{ $envelope->title }}</h2>
                </div>
                <span class="vf-badge" style="background:{{ $st['bg'] }};color:{{ $st['color'] }};">
                    <i class="material-icons" style="font-size:18px;">{{ $isComplete ? 'verified_user' : 'hourglass_empty' }}</i>
                    {{ $st['label'] }}
                </span>
            </div>

            <div style="margin-top:16px;display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;font-size:13px;">
                <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:11px;padding:11px 13px;">
                    <div style="font-size:11px;font-weight:800;color:#64748b;text-transform:uppercase;">Firmas Recolectadas</div>
                    <div style="font-size:16px;font-weight:900;color:#0f172a;margin-top:2px;">{{ $envelope->signedCount() }} de {{ $envelope->totalSignersCount() }}</div>
                </div>
                <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:11px;padding:11px 13px;">
                    <div style="font-size:11px;font-weight:800;color:#64748b;text-transform:uppercase;">Fecha de Sellado</div>
                    <div style="font-size:15px;font-weight:900;color:#0f172a;margin-top:2px;">{{ $envelope->completed_at ? $envelope->completed_at->format('d/m/Y H:i') : 'En proceso' }}</div>
                </div>
            </div>

            <div style="margin-top:14px;background:#f0fdf4;border:1px dashed #86efac;border-radius:11px;padding:12px 14px;font-size:12px;word-break:break-all;">
                <div><strong>SHA-256 Documento Original:</strong> <code>{{ $envelope->document_hash }}</code></div>
                @if($envelope->final_hash)
                    <div style="margin-top:4px;color:#14532d;"><strong>SHA-256 Sello Final de Cierre:</strong> <code>{{ $envelope->final_hash }}</code></div>
                @endif
            </div>

            <table class="vf-tbl">
                <thead>
                    <tr>
                        <th>Rol / Calidad</th>
                        <th>Firmante</th>
                        <th>Documento (Enmascarado)</th>
                        <th>Estado</th>
                        <th>Fecha Firma</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($envelope->signers as $sg)
                        @php
                            $doc = (string) ($sg->doc_number ?? '');
                            $masked = strlen($doc) > 4 ? (str_repeat('*', max(2, strlen($doc) - 4)) . substr($doc, -4)) : ($doc ?: '—');
                        @endphp
                        <tr>
                            <td style="font-weight:700;color:#14532d;">{{ $sg->role_label }}</td>
                            <td>{{ $sg->name }}</td>
                            <td style="font-family:monospace;">{{ $sg->doc_type }} {{ $masked }}</td>
                            <td>
                                <strong style="color:{{ $sg->status === 'firmado' ? '#166534' : '#b45309' }};">
                                    {{ $sg->status === 'firmado' ? 'Firmado ✓' : ucfirst($sg->status) }}
                                </strong>
                            </td>
                            <td>{{ $sg->signed_at ? $sg->signed_at->format('d/m/Y H:i') : 'Pendiente' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="margin-top:18px;font-size:11.5px;color:#64748b;text-align:center;">
                Consulta Mis Inmuebles S.A.S. · NIT 901575056-8 · Carrera 3 # 8-39 Edificio El Escorial Of. T6, Ibagué · WhatsApp +57 320 305 2255<br>
                Verificación digital al amparo de la Ley 527 de 1999, Decreto 2364 de 2012 y CGP Arts. 243–244.
            </div>
        @endif
    </div>
</div>
</body>
</html>
