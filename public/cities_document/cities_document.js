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
        $(document).on('change', '#state_document_id', function () {
            var code = $.trim($(this).val() || '');
            var $city = $('#city_document_id');
            if (!$city.length) return;
            if (!code) {
                $city.html('<option value="">Selecciona un departamento primero</option>').val('');
                refreshGeoSelect($city);
                return;
            }
            $city.html('<option value="">Cargando ciudades...</option>').val('');
            refreshGeoSelect($city);
            $.get('/public-cities/' + encodeURIComponent(code)).done(function (data) {
                var html = '<option value="">Selecciona ciudad...</option>';
                (Array.isArray(data) ? data : []).forEach(function (item) {
                    html += '<option value="' + escapeHtml(item.city_code) + '">' + escapeHtml(item.city_name) + '</option>';
                });
                $city.html(html).val('');
                refreshGeoSelect($city);
            });
        });
    });
})(jQuery);
