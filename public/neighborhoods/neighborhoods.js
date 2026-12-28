(function ($) {
    'use strict';

    function refreshGeoSelect($el) {
        if (!$el || !$el.length) return;
        try {
            if ($.fn && typeof $.fn.selectpicker === 'function' && $el.data('selectpicker')) {
                $el.selectpicker('refresh');
            }
        } catch (e) {}
        try {
            if ($el.hasClass('select2-hidden-accessible') || $el.data('select2')) {
                $el.trigger('change.select2');
            } else if ($.fn && typeof $.fn.formSelect === 'function' && !$el.hasClass('browser-default')) {
                $el.formSelect();
            }
        } catch (e) {}
    }

    function escapeHtml(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function bindCityToNeighborhood(citySelector, nbSelector) {
        $(document).on('change', citySelector, function () {
            var $city = $(this);
            var $scope = $city.closest('form');
            var $nb = $scope.length ? $scope.find(nbSelector) : $(nbSelector);
            var cityVal = $.trim($city.val() || '');
            if (!$nb.length) return;
            if (!cityVal) {
                $nb.html('<option value="">Selecciona una ciudad primero</option>').val('');
                refreshGeoSelect($nb);
                return;
            }
            $nb.html('<option value="">Cargando barrios...</option>').val('');
            refreshGeoSelect($nb);
            $.get('/neighborhoods/' + encodeURIComponent(cityVal))
                .done(function (data) {
                    var html = '<option value="">Selecciona barrio...</option>';
                    (Array.isArray(data) ? data : []).forEach(function (item) {
                        var val = item.neighborhood_code || item.id;
                        html += '<option value="' + escapeHtml(val) + '">' + escapeHtml(item.neighborhood_name) + '</option>';
                    });
                    $nb.html(html).val('');
                    refreshGeoSelect($nb);
                })
                .fail(function () {
                    $nb.html('<option value="">Sin barrios registrados</option>').val('');
                    refreshGeoSelect($nb);
                });
        });
    }

    $(function () {
        bindCityToNeighborhood('#city_id', '#neighborhood_id');
        bindCityToNeighborhood('#city_code', '#neighborhood_code');
    });
})(jQuery);
