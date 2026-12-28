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

    function bindCountryToState(countrySelector, stateSelector, citySelector, neighborhoodSelector) {
        $(document).on('change', countrySelector, function () {
            var $country = $(this);
            var $scope = $country.closest('form');
            var $state = $scope.length ? $scope.find(stateSelector) : $(stateSelector);
            var $city = $scope.length ? $scope.find(citySelector) : $(citySelector);
            var $nb = neighborhoodSelector ? ($scope.length ? $scope.find(neighborhoodSelector) : $(neighborhoodSelector)) : $();
            var countryVal = $.trim($country.val() || '');

            if ($city.length) {
                $city.html('<option value="">Selecciona un departamento primero</option>').val('');
                refreshGeoSelect($city);
            }
            if ($nb.length) {
                $nb.html('<option value="">Selecciona una ciudad primero</option>').val('');
                refreshGeoSelect($nb);
            }

            if (!$state.length) return;

            if (!countryVal) {
                $state.html('<option value="">Selecciona un país primero</option>').val('');
                refreshGeoSelect($state);
                return;
            }

            $state.html('<option value="">Cargando departamentos...</option>').val('');
            refreshGeoSelect($state);

            $.get('/public-states/' + encodeURIComponent(countryVal))
                .done(function (data) {
                    var html = '<option value="">Selecciona departamento...</option>';
                    if (Array.isArray(data) && data.length) {
                        for (var i = 0; i < data.length; i++) {
                            html += '<option value="' + escapeHtml(data[i].state_code) + '">' + escapeHtml(data[i].state_name) + '</option>';
                        }
                    } else {
                        html = '<option value="">Sin departamentos registrados</option>';
                    }
                    $state.html(html).val('');
                    refreshGeoSelect($state);
                })
                .fail(function () {
                    $state.html('<option value="">Error al cargar departamentos</option>').val('');
                    refreshGeoSelect($state);
                });
        });
    }

    $(function () {
        bindCountryToState('#country_id', '#state_id', '#city_id', '#neighborhood_id');
        bindCountryToState('#country_code', '#state_code', '#city_code', '#neighborhood_code');
    });
})(jQuery);
