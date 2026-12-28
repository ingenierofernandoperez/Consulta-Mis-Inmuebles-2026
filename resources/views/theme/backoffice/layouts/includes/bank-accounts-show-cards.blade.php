@php
    $baList = $bankAccounts ?? collect();
    $baEditUrl = $editUrl ?? null;
    $baDefaultRoute = $defaultRouteName ?? null;
    $baOwnerParam = $ownerRouteParam ?? null;
@endphp

<style>
    .cmi-bas-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(265px, 1fr));
        gap: 12px;
    }
    .cmi-bas-card {
        border: 1.5px solid #e2e8f0;
        border-radius: 13px;
        background: #f8fafc;
        padding: 13px 15px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    .cmi-bas-card.is-def {
        border-color: #15803d;
        background: linear-gradient(135deg, #f0fdf4 0%, #eff6ff 100%);
        box-shadow: 0 6px 18px rgba(21, 128, 61, .11);
    }
    .cmi-bas-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-wrap: wrap;
    }
    .cmi-bas-bank {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.88rem;
        font-weight: 800;
        color: #0f172a;
    }
    .cmi-bas-def-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 999px;
        background: #14532d;
        color: #ffffff;
        font-size: 0.69rem;
        font-weight: 800;
        letter-spacing: .04em;
        text-transform: uppercase;
    }
    .cmi-bas-type {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 999px;
        background: #dbeafe;
        color: #1e40af;
        font-size: 0.71rem;
        font-weight: 700;
    }
    .cmi-bas-num-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 8px 10px;
    }
    .cmi-bas-num-row code {
        font-size: 0.92rem;
        font-weight: 800;
        color: #1e3a8a;
        word-break: break-all;
    }
    .cmi-bas-copy-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 9px;
        border-radius: 7px;
        background: #1d4ed8;
        color: #ffffff !important;
        border: none;
        font-size: 0.71rem;
        font-weight: 700;
        cursor: pointer;
        flex-shrink: 0;
    }
    .cmi-bas-meta {
        font-size: 0.76rem;
        color: #475569;
        line-height: 1.45;
    }
    .cmi-bas-foot {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding-top: 6px;
        border-top: 1px solid rgba(148, 163, 184, .2);
    }
    .cmi-bas-setdef-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 11px;
        border-radius: 8px;
        background: #0f172a;
        color: #ffffff !important;
        border: none;
        font-size: 0.73rem;
        font-weight: 700;
        cursor: pointer;
    }
    .cmi-bas-setdef-btn:hover { background: #14532d; }
</style>

@if($baList->isNotEmpty())
    <div class="cmi-bas-grid">
        @foreach($baList as $acc)
            @php
                $isDef = method_exists($acc, 'isDefault') ? $acc->isDefault() : false;
                $bankName = optional($acc->bank)->name ?: 'Entidad Bancaria';
                $typeName = optional($acc->typeAccountBank)->name ?: 'Cuenta';
                $accNum = trim((string) ($acc->bank_account_number ?? ''));
            @endphp
            <div class="cmi-bas-card {{ $isDef ? 'is-def' : '' }}">
                <div class="cmi-bas-top">
                    <span class="cmi-bas-bank">
                        <i class="material-icons" style="font-size:18px;color:{{ $isDef ? '#15803d' : '#475569' }};">account_balance</i>
                        {{ $bankName }}
                    </span>
                    @if($isDef)
                        <span class="cmi-bas-def-pill">★ Predeterminada</span>
                    @endif
                </div>

                <div>
                    <span class="cmi-bas-type">{{ $typeName }}</span>
                </div>

                <div class="cmi-bas-num-row">
                    <code>{{ $accNum !== '' ? $accNum : 'Sin número' }}</code>
                    @if($accNum !== '')
                        <button type="button" class="cmi-bas-copy-btn" onclick="cmiBasCopy('{{ addslashes($accNum) }}', this)">
                            <i class="material-icons" style="font-size:13px;">content_copy</i> Copiar
                        </button>
                    @endif
                </div>

                @if(!empty($acc->account_holder) || !empty($acc->holder_document) || !empty($acc->notes))
                    <div class="cmi-bas-meta">
                        @if(!empty($acc->account_holder))
                            <div><strong>Titular:</strong> {{ $acc->account_holder }} @if(!empty($acc->holder_document)) ({{ $acc->holder_document }}) @endif</div>
                        @elseif(!empty($acc->holder_document))
                            <div><strong>Documento/NIT:</strong> {{ $acc->holder_document }}</div>
                        @endif
                        @if(!empty($acc->notes))
                            <div><strong>Uso:</strong> {{ $acc->notes }}</div>
                        @endif
                    </div>
                @endif

                @if(!$isDef && $baDefaultRoute && $baOwnerParam !== null && !empty($acc->id))
                    <div class="cmi-bas-foot">
                        <form method="POST" action="{{ route($baDefaultRoute, [$baOwnerParam, $acc->id]) }}" style="margin:0;">
                            @csrf
                            <button type="submit" class="cmi-bas-setdef-btn">
                                <i class="material-icons" style="font-size:14px;">star_border</i> Dejar como predeterminada
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
@else
    <div style="padding:18px;border-radius:12px;border:1.5px dashed #cbd5e1;background:#f8fafc;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;">
        <div>
            <strong style="display:block;color:#0f172a;font-size:0.86rem;">No hay cuentas bancarias registradas</strong>
            <small class="cmi-muted">Agrega una o varias cuentas bancarias y selecciona cuál será la predeterminada.</small>
        </div>
        @if($baEditUrl)
            <a href="{{ $baEditUrl }}" class="btn-small green darken-2" style="color:#ffffff !important;border-radius:9px;">
                <i class="material-icons left">add_circle_outline</i>Agregar Cuentas
            </a>
        @endif
    </div>
@endif

<script>
if (!window.cmiBasCopy) {
    window.cmiBasCopy = function(text, btn) {
        var ok = function() {
            if (!btn) return;
            var prev = btn.innerHTML;
            btn.innerHTML = '<i class="material-icons" style="font-size:13px;">check</i> Copiado';
            setTimeout(function() { btn.innerHTML = prev; }, 1800);
        };
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(ok).catch(function() {});
        } else {
            var ta = document.createElement('textarea');
            ta.value = text;
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
            ok();
        }
    };
}
</script>
