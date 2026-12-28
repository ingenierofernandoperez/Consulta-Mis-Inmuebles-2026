(function ($) {
    'use strict';

    function refreshGeoSelect($el) {
        if (!$el || !$el.length) return;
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

    $(function () {
        $(document).on('change', '#country_document_id', function () {
            var code = $.trim($(this).val() || '');
            var $state = $('#state_document_id');
            var $city = $('#city_document_id');
            if ($city.length) {
                $city.html('<option value="">Selecciona un departamento primero</option>').val('');
                refreshGeoSelect($city);
            }
            if (!$state.length) return;
            if (!code) {
                $state.html('<option value="">Selecciona un país primero</option>').val('');
                refreshGeoSelect($state);
                return;
            }
            $state.html('<option value="">Cargando departamentos...</option>').val('');
            refreshGeoSelect($state);
            $.get('/public-states/' + encodeURIComponent(code)).done(function (data) {
                var html = '<option value="">Selecciona departamento...</option>';
                (Array.isArray(data) ? data : []).forEach(function (item) {
                    html += '<option value="' + escapeHtml(item.state_code) + '">' + escapeHtml(item.state_name) + '</option>';
                });
                $state.html(html).val('');
                refreshGeoSelect($state);
            });
        });
    });
})(jQuery);
