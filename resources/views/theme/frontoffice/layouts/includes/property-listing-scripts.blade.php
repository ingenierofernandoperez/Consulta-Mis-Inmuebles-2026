<script>
    (function() {
        function restoreNativeSelects() {
            if (!window.jQuery || !jQuery.fn.selectpicker) return;
            jQuery('.cmi-native-select').each(function() {
                var $el = jQuery(this);
                if ($el.data('selectpicker')) {
                    try {
                        $el.selectpicker('destroy');
                    } catch (err) {}
                }
            });
        }

        function initListingFilter() {
            var grid = document.getElementById('cmiListingGrid');
            if (!grid) return;

            var cards = Array.prototype.slice.call(grid.querySelectorAll('.cmi-pcard'));
            var searchInput = document.getElementById('cmiInstantSearch');
            var catSelect = document.getElementById('cmiInstantCat');
            var citySelect = document.getElementById('cmiInstantCity');
            var sortSelect = document.getElementById('cmiInstantSort');
            var totalBadge = document.getElementById('cmiListTotalBadge');
            var emptyBox = document.getElementById('cmiInstantEmpty');
            var resetBtn = document.getElementById('cmiInstantReset');

            function update() {
                var term = searchInput ? searchInput.value.trim().toLowerCase() : '';
                var cat = catSelect ? catSelect.value : '';
                var city = citySelect ? citySelect.value : '';
                var sort = sortSelect ? sortSelect.value : 'newest';

                cards.sort(function(a, b) {
                    var pa = parseFloat(a.getAttribute('data-price') || '0');
                    var pb = parseFloat(b.getAttribute('data-price') || '0');
                    var aa = parseFloat(a.getAttribute('data-area') || '0');
                    var ab = parseFloat(b.getAttribute('data-area') || '0');
                    var da = parseInt(a.getAttribute('data-date') || '0', 10);
                    var db = parseInt(b.getAttribute('data-date') || '0', 10);

                    if (sort === 'price-asc') {
                        if (pa === 0 && pb > 0) return 1;
                        if (pb === 0 && pa > 0) return -1;
                        return pa - pb;
                    }
                    if (sort === 'price-desc') return pb - pa;
                    if (sort === 'area-desc') return ab - aa;
                    return db - da;
                });

                var visible = 0;
                cards.forEach(function(card) {
                    grid.appendChild(card);

                    var cCat = card.getAttribute('data-category-name') || '';
                    var cCity = card.getAttribute('data-city-name') || '';
                    var cSearch = card.getAttribute('data-search') || '';

                    var ok = (cat === '' || cCat === cat) &&
                             (city === '' || cCity === city) &&
                             (term === '' || cSearch.indexOf(term) !== -1);

                    card.classList.toggle('cmi-hidden-item', !ok);
                    if (ok) visible++;
                });

                if (totalBadge) {
                    totalBadge.textContent = visible + (visible === 1 ? ' inmueble' : ' inmuebles');
                }
                if (emptyBox) {
                    emptyBox.style.display = visible === 0 ? 'block' : 'none';
                }
            }

            if (searchInput) searchInput.addEventListener('input', update);
            if (catSelect) catSelect.addEventListener('change', update);
            if (citySelect) citySelect.addEventListener('change', update);
            if (sortSelect) sortSelect.addEventListener('change', update);

            if (resetBtn) {
                resetBtn.addEventListener('click', function() {
                    if (searchInput) searchInput.value = '';
                    if (catSelect) catSelect.value = '';
                    if (citySelect) citySelect.value = '';
                    if (sortSelect) sortSelect.value = 'newest';
                    update();
                });
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(restoreNativeSelects, 50);
            initListingFilter();
        });

        if (window.jQuery) {
            jQuery(window).on('load', restoreNativeSelects);
        }
    })();
</script>
