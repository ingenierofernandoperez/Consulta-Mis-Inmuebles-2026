<div style="max-width:1240px;margin:0 auto 28px;padding:0 16px;">
    @include('theme.frontoffice.layouts.includes.adsense-slot', ['variant' => 'horizontal', 'margin' => '0 auto', 'maxWidth' => '1240px'])
</div>
<script>
window.CMI_LAW = @json(config('colombia_real_estate'));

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
        // Soportar miles con punto (ej. 250.000.000) o decimales en tasas (ej. 11.5)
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
        var msg = 'Hola Consulta Mis Inmuebles, acabo de realizar esta simulación en el portal:\n\n'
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
</script>
