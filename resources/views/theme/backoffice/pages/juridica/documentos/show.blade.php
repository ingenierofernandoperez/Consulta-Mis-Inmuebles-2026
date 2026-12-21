@extends('theme.backoffice.layouts.admin')

@section('title', 'Ficha del Modelo · ' . $template->code)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <style>
        .jur-meta-bar { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-bottom: 16px; }
        .jur-pill { display: inline-flex; align-items: center; gap: 5px; padding: 5px 12px; border-radius: 999px; font-size: 12px; font-weight: 800; }
        .jur-show-grid { display: grid; grid-template-columns: 360px minmax(0, 1fr); gap: 18px; align-items: start; }
        @media (max-width: 1050px) { .jur-show-grid { grid-template-columns: 1fr; } }
        .jur-panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px 20px; box-shadow: 0 4px 12px rgba(15,23,42,.04); margin-bottom: 16px; }
        .jur-paper { background: #fff; border: 1px solid #cbd5e1; border-radius: 12px; padding: 34px 38px; font-family: Georgia, "Times New Roman", serif; font-size: 14.5px; line-height: 1.7; color: #111827; box-shadow: 0 8px 24px rgba(15,23,42,.06); min-height: 360px; }
        .jur-paper h2, .jur-paper h3 { font-family: Arial, sans-serif; color: #0f291e; }
        .jur-paper p { text-align: justify; margin-bottom: 12px; }
        .jur-sim-field { margin-bottom: 10px; }
        .jur-sim-field label { display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 3px; }
        .jur-sim-field input { width: 100% !important; box-sizing: border-box !important; border: 1px solid #cbd5e1 !important; border-radius: 8px !important; padding: 7px 10px !important; height: auto !important; margin: 0 !important; font-size: 12.5px !important; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.juridica.documentos.index') }}" style="color:black;">Jurídica · Documentos</a></li>
    <li class="breadcrumb-item active">{{ $template->code }}</li>
@endsection

@section('content')
@php
    $stMeta = $template->statusMeta();
    $catMeta = $template->contracting_category && isset($contractTypes[$template->contracting_category])
        ? $contractTypes[$template->contracting_category] : null;
@endphp
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'description',
        'title' => $template->title,
        'subtitle' => $template->code . ' · ' . $template->part_name . ($template->title_section ? (' › ' . $template->title_section) : '') . ($template->source_page ? (' · Índice Pág. ' . $template->source_page) : ''),
        'actions' => array_values(array_filter([
            ['label' => $template->hasBody() ? 'Editar / Parametrizar' : 'Cargar Texto del Modelo', 'url' => route('backoffice.juridica.documentos.edit', $template->id), 'icon' => 'tune', 'primary' => true],
            $template->hasBody() ? ['label' => 'Usar en Contratación', 'url' => route('backoffice.juridica.contrataciones.create', ['template_id' => $template->id, 'type' => $template->contracting_category ?: 'venta']), 'icon' => 'gavel'] : null,
            $template->hasBody() ? ['label' => 'Enviar a Firma Electrónica', 'url' => route('backoffice.juridica.firmas.create', ['source' => 'modelo', 'id' => $template->id]), 'icon' => 'border_color'] : null,
            ['label' => 'Volver a Biblioteca', 'url' => route('backoffice.juridica.documentos.index'), 'icon' => 'arrow_back'],
        ])),
    ])

    @if(session('success'))
        <div class="card-panel green lighten-5 green-text text-darken-4" style="border-radius:12px;border:1px solid #bbf7d0;padding:12px 16px;font-weight:700;">
            <i class="material-icons tiny" style="vertical-align:middle;margin-right:6px;">check_circle</i>{{ session('success') }}
        </div>
    @endif

    <div class="jur-meta-bar">
        <span class="jur-pill" style="background:{{ $stMeta['bg'] }};color:{{ $stMeta['color'] }};">
            <i class="material-icons" style="font-size:15px;">{{ $stMeta['icon'] }}</i> {{ $stMeta['label'] }}
        </span>
        @if($catMeta)
            <span class="jur-pill" style="background:{{ $catMeta['bg'] }};color:{{ $catMeta['color'] }};">
                <i class="material-icons" style="font-size:15px;">{{ $catMeta['icon'] }}</i> Pilar: {{ $catMeta['label'] }}
            </span>
        @endif
        @if($template->area_tag)
            <span class="jur-pill" style="background:#f1f5f9;color:#334155;">Área: {{ $template->area_tag }}</span>
        @endif
        <span class="jur-pill" style="background:#eff6ff;color:#1e40af;">Versión v{{ $template->version }} · {{ $template->usage_count }} contrataciones</span>
        <span class="jur-pill" style="background:#f0fdf4;color:#166534;">{{ count($variables) }} variables dinámicas</span>
    </div>

    @if($template->legal_basis)
        <div class="jur-panel" style="background:#f8fafc;padding:12px 16px;">
            <strong style="color:#0f291e;font-size:12.5px;"><i class="material-icons tiny" style="vertical-align:middle;">gavel</i> Fundamento Normativo:</strong>
            <span style="font-size:13px;color:#334155;margin-left:6px;">{{ $template->legal_basis }}</span>
        </div>
    @endif

    @if(!$template->hasBody())
        <div class="jur-panel" style="text-align:center;padding:42px 24px;border:2px dashed #cbd5e1;">
            <i class="material-icons" style="font-size:54px;color:#f59e0b;">hourglass_empty</i>
            <h5 style="font-weight:800;color:#0f172a;margin:10px 0 6px;">Título Indexado · Pendiente de Cargar y Dinamizar el Modelo</h5>
            <p style="color:#64748b;max-width:600px;margin:0 auto 20px;font-size:13.5px;">
                Este registro corresponde al título oficial del Índice General (<strong>{{ $template->code }}</strong>{{ $template->source_page ? ', Pág. ' . $template->source_page : '' }}).
                Cuando tengas el texto del modelo, haz clic abajo para pegarlo y parametrizarlo con variables automáticas.
            </p>
            <a href="{{ route('backoffice.juridica.documentos.edit', $template->id) }}" class="btn waves-effect waves-light green darken-3 white-text" style="border-radius:10px;text-transform:none;font-weight:800;">
                <i class="material-icons">note_add</i><span>Cargar y Dinamizar Ahora</span>
            </a>
        </div>
    @else
        <div class="jur-show-grid">
            <div class="jur-panel">
                <h6 style="margin:0 0 6px;font-size:14.5px;font-weight:800;color:#0f291e;display:flex;align-items:center;gap:7px;">
                    <i class="material-icons green-text text-darken-3" style="font-size:20px;flex-shrink:0;">play_circle_filled</i>
                    <span>Simulador y Generador Rápido</span>
                </h6>
                <p style="font-size:12px;color:#64748b;margin:0 0 14px;">Completa las variables para probar el documento en vivo o descargarlo directamente.</p>

                <form id="jurQuickForm" method="POST" action="{{ route('backoffice.juridica.documentos.quick_print', $template->id) }}" target="_blank">
                    @csrf
                    <div style="max-height:430px;overflow-y:auto;padding-right:4px;">
                        @foreach($variables as $var)
                            <div class="jur-sim-field">
                                <label>{{ $var['label'] }} <span style="font-family:monospace;color:#64748b;font-weight:500;">({{ $var['key'] }})</span></label>
                                <input type="text" name="values[{{ $var['key'] }}]" value="{{ $defaultContext[$var['key']] ?? '' }}" placeholder="Ingresa {{ strtolower($var['label']) }}...">
                            </div>
                        @endforeach
                    </div>

                    <div style="display:flex;flex-direction:column;gap:9px;margin-top:14px;">
                        <button type="button" id="btnQuickPreview" class="btn waves-effect waves-light green darken-3 white-text" style="width:100%;">
                            <i class="material-icons">stars</i>
                            <span>Actualizar Vista Previa</span>
                        </button>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                            <button type="submit" class="btn-small blue-grey darken-3 white-text" style="width:100%;">
                                <i class="material-icons">print</i>
                                <span>Imprimir / PDF</span>
                            </button>
                            <button type="button" id="btnQuickWord" class="btn-small deep-purple darken-2 white-text" style="width:100%;">
                                <i class="material-icons">description</i>
                                <span>Word (.doc)</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div>
                <div class="jur-paper" id="jurCompiledPreview">
                    {!! \App\Services\LegalTemplateEngine::compile($template->body_html, $defaultContext, true) !!}
                </div>

                @if($recentContracts->isNotEmpty())
                    <div class="jur-panel" style="margin-top:16px;">
                        <h6 style="margin:0 0 10px;font-size:14px;font-weight:800;color:#0f291e;">Contrataciones generadas con este modelo</h6>
                        <table class="striped">
                            <thead><tr><th>Código</th><th>Título</th><th>Estado</th><th>Fecha</th></tr></thead>
                            <tbody>
                                @foreach($recentContracts as $c)
                                    <tr>
                                        <td><a href="{{ route('backoffice.juridica.contrataciones.show', $c->id) }}" style="font-family:monospace;font-weight:800;">{{ $c->code }}</a></td>
                                        <td>{{ $c->title }}</td>
                                        <td><span style="background:{{ $c->statusMeta()['bg'] }};color:{{ $c->statusMeta()['color'] }};padding:2px 8px;border-radius:999px;font-size:11px;font-weight:800;">{{ $c->statusMeta()['label'] }}</span></td>
                                        <td>{{ $c->created_at ? $c->created_at->format('d/m/Y') : '' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection

@section('foot')
<script>
$(function () {
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    $('#btnQuickPreview').on('click', function () {
        var $btn = $(this).prop('disabled', true);
        $.post("{{ route('backoffice.juridica.documentos.preview_compile', $template->id) }}", $('#jurQuickForm').serialize(), function (resp) {
            if (resp.success) {
                $('#jurCompiledPreview').html(resp.html);
                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Vista previa compilada (' + resp.missing_count + ' variables por diligenciar)', showConfirmButton: false, timer: 2400 });
            }
        }).always(function () { $btn.prop('disabled', false); });
    });

    $('#btnQuickWord').on('click', function () {
        var form = document.getElementById('jurQuickForm');
        var origAction = form.action;
        var origTarget = form.target;
        form.action = "{{ route('backoffice.juridica.documentos.quick_word', $template->id) }}";
        form.target = '_self';
        form.submit();
        form.action = origAction;
        form.target = origTarget;
    });
});
</script>
@endsection
