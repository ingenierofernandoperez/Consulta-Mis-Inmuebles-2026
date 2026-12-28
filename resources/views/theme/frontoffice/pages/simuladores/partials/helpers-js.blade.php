<div style="max-width:1240px;margin:0 auto 28px;padding:0 16px;">
    @include('theme.frontoffice.layouts.includes.adsense-slot', ['variant' => 'horizontal', 'margin' => '0 auto', 'maxWidth' => '1240px'])
</div>
<script>
window.CMI_LAW = @json(config('colombia_real_estate'));

window.CMI_PROP_CTX = (function () {
    try {
        var sp = new URLSearchParams(window.location.search);
        var valor = parseFloat(sp.get('valor') || '0') || 0;
        var canon = parseFloat(sp.get('canon') || '0') || 0;
        var admon = parseFloat(sp.get('admon') || '0') || 0;
        var codigo = (sp.get('codigo') || '').trim();
        var inmueble = (sp.get('inmueble') || '').trim();
        var ref = (sp.get('ref') || '').trim();
        if (!valor && !canon && !codigo) return null;
        return { valor: valor, canon: canon, admon: admon, codigo: codigo, inmueble: inmueble, ref: ref };
    } catch (e) {
        return null;
    }
})();

window.CMI_SIM = {
    fmt: function (n) {
        var v = Math.round(Number(n) || 0);
        return v.toLocaleString('es-CO');
    },
    cop: function (n) {
        return '$' + this.fmt(n);
    },
    pct: function (n, dec) {
        var d = typeof dec === 'number' ? dec : 2;
        return (Number(n) || 0).toLocaleString('es-CO', { minimumFractionDigits: d, maximumFractionDigits: d }) + '%';
    },
    num: function (id, fallback) {
        var el = document.getElementById(id);
        if (!el) return fallback || 0;
        var raw = String(el.value || '').replace(/[^\d.,-]/g, '');
        if (el.type === 'number') {
            var v = parseFloat(el.value);
            return isNaN(v) ? (fallback || 0) : v;
        }
        var clean = raw.replace(/\./g, '').replace(',', '.');
        var v2 = parseFloat(clean);
        return isNaN(v2) ? (fallback || 0) : v2;
    },
    setText: function (id, val) {
        var el = document.getElementById(id);
        if (el) el.textContent = val;
    },
    setHtml: function (id, html) {
        var el = document.getElementById(id);
        if (el) el.innerHTML = html;
    },
    eaToMv: function (tasaEA) {
        return Math.pow(1 + (tasaEA / 100), 1 / 12) - 1;
    },
    pmt: function (principal, tasaMensual, meses) {
        if (principal <= 0 || meses <= 0) return 0;
        if (tasaMensual <= 0) return principal / meses;
        var f = Math.pow(1 + tasaMensual, meses);
        return principal * (tasaMensual * f) / (f - 1);
    },
    waUrl: function (summaryText) {
        var phone = (window.CMI_LAW && window.CMI_LAW.whatsapp_phone) || '573203052255';
        var propHeader = '';
        if (window.CMI_PROP_CTX && window.CMI_PROP_CTX.codigo) {
            propHeader = '*Inmueble Cód. ' + window.CMI_PROP_CTX.codigo + ':* ' + (window.CMI_PROP_CTX.inmueble || '') + '\n';
            if (window.CMI_PROP_CTX.ref) propHeader += '*Ficha del inmueble:* ' + window.CMI_PROP_CTX.ref + '\n';
            propHeader += '\n';
        }
        var msg = 'Hola Consulta Mis Inmuebles, acabo de realizar esta simulación en el portal:\n\n'
            + propHeader
            + summaryText
            + '\n\n*URL:* ' + window.location.href
            + '\n\nQuisiera recibir asesoría personalizada.';
        return 'https://wa.me/' + phone + '?text=' + encodeURIComponent(msg);
    },
    bindPresets: function (callback) {
        document.querySelectorAll('[data-preset-target]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var target = document.getElementById(this.getAttribute('data-preset-target'));
                if (target) {
                    target.value = this.getAttribute('data-preset-val');
                    if (typeof callback === 'function') callback();
                }
            });
        });
    },
    copyText: function (elementId, btnEl) {
        var el = document.getElementById(elementId);
        if (!el) return;
        var txt = el.textContent || el.innerText || '';
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(txt);
        } else {
            var ta = document.createElement('textarea');
            ta.value = txt;
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
        }
        if (btnEl) {
            var orig = btnEl.innerHTML;
            btnEl.innerHTML = '<i class="fa fa-check"></i> ¡Texto copiado!';
            setTimeout(function () { btnEl.innerHTML = orig; }, 2200);
        }
    }
};

// Precarga automática de datos cuando el visitante llega desde el detalle de un inmueble
(function () {
    var ctx = window.CMI_PROP_CTX;
    if (!ctx) return;

    function applyPropContext() {
        var setVal = function (id, val) {
            var el = document.getElementById(id);
            if (!el || !val || val <= 0) return false;
            el.value = Math.round(val);
            el.dispatchEvent(new Event('input', { bubbles: true }));
            el.dispatchEvent(new Event('change', { bubbles: true }));
            return true;
        };

        if (ctx.valor > 0) {
            setVal('valor_inmueble', ctx.valor);
            setVal('valor_venta', ctx.valor);
            setVal('gan_precio_venta', ctx.valor);
            setVal('gan_costo_fiscal', Math.round(ctx.valor * 0.55));
            setVal('saldo_actual', Math.round(ctx.valor * 0.70));
            setVal('gas_monto_hipoteca', Math.round(ctx.valor * 0.70));
            setVal('cap_ahorros', Math.round(ctx.valor * 0.30));
            setVal('cn_val_comercial', ctx.valor);
            setVal('inc_valor_comercial', ctx.valor);
            setVal('roi_precio', ctx.valor);
            setVal('cva_precio', ctx.valor);
        }
        if (ctx.canon > 0) {
            setVal('req_canon', ctx.canon);
            setVal('inc_canon', ctx.canon);
            setVal('pr_canon', ctx.canon);
            setVal('ind_canon', ctx.canon);
            setVal('roi_canon', ctx.canon);
            setVal('cva_arriendo', ctx.canon);
            setVal('req_ingresos', Math.max(3500000, Math.round((ctx.canon + ctx.admon) * 2.2)));
        }
        if (ctx.admon >= 0 && document.getElementById('req_admon')) {
            var elAd = document.getElementById('req_admon');
            elAd.value = Math.round(ctx.admon);
            elAd.dispatchEvent(new Event('input', { bubbles: true }));
        }
        if (ctx.admon >= 0) {
            ['inc_admon', 'cn_admon', 'pr_admon'].forEach(function (id) {
                var el = document.getElementById(id);
                if (el) {
                    el.value = Math.round(ctx.admon);
                    el.dispatchEvent(new Event('input', { bubbles: true }));
                }
            });
        }

        // Mostrar banner contextual con enlace de regreso al inmueble
        var simContainer = document.querySelector('.cmi-sim-container') || document.querySelector('.cmi-sim-page');
        if (simContainer && !document.getElementById('cmiPropCtxBanner')) {
            var banner = document.createElement('div');
            banner.id = 'cmiPropCtxBanner';
            banner.style.cssText = 'background:linear-gradient(135deg,#ecfdf5,#f0f9ff);border:1px solid #86efac;border-left:5px solid #1b5e20;border-radius:12px;padding:13px 16px;margin:0 auto 18px;max-width:1240px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;';
            var info = document.createElement('div');
            info.style.cssText = 'font-size:13px;color:#0f172a;line-height:1.45;';
            var badge = document.createElement('strong');
            badge.style.color = '#14532d';
            badge.textContent = 'Simulando para Inmueble Cód. ' + (ctx.codigo || 'Seleccionado') + ': ';
            info.appendChild(badge);
            var titleSpan = document.createElement('span');
            titleSpan.textContent = ctx.inmueble || 'Datos precargados automáticamente';
            info.appendChild(titleSpan);
            banner.appendChild(info);

            if (ctx.ref && /^https?:\/\//i.test(ctx.ref)) {
                var back = document.createElement('a');
                back.href = ctx.ref;
                back.style.cssText = 'display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:8px;background:#1b5e20;color:#ffffff;font-size:12px;font-weight:800;text-decoration:none;white-space:nowrap;';
                back.innerHTML = '<i class="fa fa-arrow-left"></i> Volver al Inmueble';
                banner.appendChild(back);
            }
            simContainer.insertBefore(banner, simContainer.firstChild);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () { setTimeout(applyPropContext, 60); });
    } else {
        setTimeout(applyPropContext, 60);
    }
})();

// Garantizar listas <select> nativas legibles (evita que bootstrap-select oculte o doble-bordee los selectores)
(function () {
    function unwrapSimSelects() {
        try {
            if (window.jQuery && jQuery.fn && typeof jQuery.fn.selectpicker === 'function') {
                jQuery('.cmi-sim-select, .cmi-psim-select').each(function () {
                    var $el = jQuery(this);
                    if ($el.is('select') && ($el.data('selectpicker') || $el.parent().hasClass('bootstrap-select'))) {
                        $el.selectpicker('destroy');
                        $el.show();
                    }
                });
            }
        } catch (e) {}
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () { setTimeout(unwrapSimSelects, 50); });
    } else {
        setTimeout(unwrapSimSelects, 50);
    }
    window.addEventListener('load', function () { setTimeout(unwrapSimSelects, 80); });
})();
</script>
