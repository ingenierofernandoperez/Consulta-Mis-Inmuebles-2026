<header class="navbar" id="top" role="banner">
    @include('theme.frontoffice.layouts.includes.navbar-header')
    @include('theme.frontoffice.layouts.includes.navbar')
    <div id="fb-root"></div>
    <div id="fb-customer-chat" class="fb-customerchat"></div>
</header>

<script>
(function () {
    if (window.__cmiHeaderInit) return;
    window.__cmiHeaderInit = true;

    document.addEventListener('DOMContentLoaded', function () {
        // 1. Sombra y compactación suave al hacer scroll
        var navEl = document.querySelector('.navigation');
        function syncScrollState() {
            if (!navEl) return;
            navEl.classList.toggle('is-cmi-scrolled', window.scrollY > 18);
        }
        syncScrollState();
        window.addEventListener('scroll', syncScrollState, { passive: true });

        // 2. Filtro en vivo dentro del Mega-Menú de Servicios
        var svcSearch = document.getElementById('cmiNavSvcSearch');
        var svcList = document.getElementById('cmiNavSvcList');
        var svcEmpty = document.getElementById('cmiNavSvcEmpty');
        if (svcSearch && svcList) {
            svcSearch.addEventListener('click', function (e) { e.stopPropagation(); });
            svcSearch.addEventListener('input', function () {
                var q = String(svcSearch.value || '').trim().toLowerCase();
                var items = svcList.querySelectorAll('[data-svc-name]');
                var visible = 0;
                items.forEach(function (el) {
                    var hay = (el.getAttribute('data-svc-name') || '').toLowerCase();
                    var show = !q || hay.indexOf(q) !== -1;
                    el.style.display = show ? '' : 'none';
                    if (show) visible++;
                });
                if (svcEmpty) {
                    svcEmpty.style.display = visible === 0 ? 'block' : 'none';
                }
            });
        }

        // 3. Acordeón táctil para dropdowns en móvil/tablet (<= 991px)
        var ddItems = document.querySelectorAll('.cmi-main-nav > li.cmi-has-dd');
        ddItems.forEach(function (li) {
            var trigger = li.querySelector(':scope > a.cmi-dd-trigger');
            if (!trigger) return;
            trigger.addEventListener('click', function (e) {
                if (window.innerWidth <= 991) {
                    var wasOpen = li.classList.contains('is-open');
                    if (!wasOpen) {
                        e.preventDefault();
                        ddItems.forEach(function (other) {
                            if (other !== li) other.classList.remove('is-open');
                        });
                        li.classList.add('is-open');
                        trigger.setAttribute('aria-expanded', 'true');
                    }
                }
            });
        });

        // Cerrar dropdowns al hacer clic fuera
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.cmi-main-nav')) {
                ddItems.forEach(function (li) {
                    li.classList.remove('is-open');
                    var t = li.querySelector(':scope > a.cmi-dd-trigger');
                    if (t) t.setAttribute('aria-expanded', 'false');
                });
            }
        });
    });
})();
</script>
