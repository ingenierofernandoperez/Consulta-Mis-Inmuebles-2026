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
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function bindStateToCity(stateSelector, citySelector, neighborhoodSelector) {
        $(document).on('change', stateSelector, function () {
            var $state = $(this);
            var $scope = $state.closest('form');
            var $city = $scope.length ? $scope.find(citySelector) : $(citySelector);
            var $nb = neighborhoodSelector ? ($scope.length ? $scope.find(neighborhoodSelector) : $(neighborhoodSelector)) : $();
            var stateVal = $.trim($state.val() || '');

            if ($nb.length) {
                $nb.html('<option value="">Selecciona una ciudad primero</option>').val('');
                refreshGeoSelect($nb);
            }

            if (!$city.length) return;

            if (!stateVal) {
                $city.html('<option value="">Selecciona un departamento primero</option>').val('');
                refreshGeoSelect($city);
                return;
            }

            $city.html('<option value="">Cargando ciudades...</option>').val('');
            refreshGeoSelect($city);

            $.get('/public-cities/' + encodeURIComponent(stateVal))
                .done(function (data) {
                    var html = '<option value="">Selecciona ciudad...</option>';
                    if (Array.isArray(data) && data.length) {
                        for (var i = 0; i < data.length; i++) {
                            html += '<option value="' + escapeHtml(data[i].city_code) + '">' + escapeHtml(data[i].city_name) + '</option>';
                        }
                    } else {
                        html = '<option value="">Sin ciudades registradas</option>';
                    }
                    $city.html(html).val('');
                    refreshGeoSelect($city);
                })
                .fail(function () {
                    $city.html('<option value="">Error al cargar ciudades</option>').val('');
                    refreshGeoSelect($city);
                });
        });
    }

    $(function () {
        bindStateToCity('#state_id', '#city_id', '#neighborhood_id');
        bindStateToCity('#state_code', '#city_code', '#neighborhood_code');
    });
})(jQuery);
