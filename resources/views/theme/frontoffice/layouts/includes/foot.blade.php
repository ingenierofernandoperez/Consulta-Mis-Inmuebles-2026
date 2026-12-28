    <script type="text/javascript" src="{{ asset('assets/frontoffice/js/jquery-2.1.0.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/frontoffice/js/custom-cmi.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/jquery-migrate-1.2.1.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/bootstrap/js/bootstrap.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/smoothscroll.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/owl.carousel.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/bootstrap-select.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/jquery.validate.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/jquery.placeholder.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/icheck.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/jquery.vanillabox-0.1.5.min.js') }}">
    </script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/retina-1.1.0.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/jshashtable-2.1_src.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/jquery.numberformatter-1.2.3.js') }}">
    </script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/tmpl.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/jquery.dependClass-0.1.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/draggable-0.1.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/jquery.slider.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/custom.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/sweetalert2@11.js') }}"></script>
    @include('sweetalert::alert')
    <!--[if gt IE 8]>
    <script type="text/javascript" src="{{-- asset('assets/frontoffice/js/ie.js') --}}"></script>
    <![endif]-->
    <script type="text/javascript">
        $(window).load(function() {
            initializeOwl(false);
        });
        $(document).ready(function() {
            try {
                var $slider = $(".homepage-slider");
                if ($slider.length) {
                    $slider.owlCarousel({
                        items: 1,
                        loop: true,
                        autoplay: true,
                        autoplayTimeout: 5000,
                        nav: true
                    });
                    console.log("Slider inicializado correctamente");
                }
            } catch (e) {
                console.error("Error en OwlCarousel: ", e);
                // Si falla, mostramos el contenedor manualmente
                $(".homepage-slider").show();
            }
        });
    </script>
    <script async defer crossorigin="anonymous"
        src="https://connect.facebook.net/es_LA/sdk.js#xfbml=1&version=v15.0&appId=131647651863800&autoLogAppEvents=1"
        nonce="EWBYf2HG"></script>
    <script type="text/javascript">
        var chatbox = document.getElementById('fb-customer-chat');
        if (chatbox) {
            chatbox.setAttribute("page_id", "576802862996299");
            chatbox.setAttribute("attribution", "biz_inbox");
        }
    </script>
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'es',
                includedLanguages: 'en,es,ca,eu,gl,fr,it,pt,de',
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
                gaTrack: true
            }, 'google_translate_element');
        }
    </script>
    <script async defer type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MWC5KBX" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    @include('theme.frontoffice.layouts.includes.whatsapp-float')
    @include('theme.frontoffice.layouts.includes.messenger-float')
    <script type="text/javascript">
        (function () {
            function syncCmiFixedNavOffset() {
                if (!document.body.classList.contains('navigation-fixed-top')) return;
                var nav = document.querySelector('.navigation');
                if (!nav) return;
                var isFixed = window.getComputedStyle(nav).position === 'fixed';
                var navHeight = isFixed ? Math.ceil(nav.getBoundingClientRect().height) : 0;
                var hero = document.querySelector('.cmi-hero-banner');
                if (hero) {
                    hero.style.marginTop = navHeight + 'px';
                } else {
                    var content = document.getElementById('page-content');
                    if (content && navHeight > 0) {
                        content.style.paddingTop = (navHeight + 16) + 'px';
                    }
                }
            }
            document.addEventListener('DOMContentLoaded', syncCmiFixedNavOffset);
            window.addEventListener('load', syncCmiFixedNavOffset);
            window.addEventListener('resize', syncCmiFixedNavOffset);
        })();
    </script>
    @if(auth()->check() && session()->get('show_login_notifications_modal', false))
        @include('theme.backoffice.layouts.includes.notifications-modal')
    @endif
    <script type="text/javascript">
        (function () {
            var statesCache = {};
            var citiesCache = {};
            var reqCounter = 0;

            function escapeHtml(str) {
                return String(str == null ? '' : str)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function refreshSelectUI(el) {
                if (!el) return;
                try {
                    if (window.jQuery && jQuery.fn && typeof jQuery.fn.selectpicker === 'function') {
                        var $el = jQuery(el);
                        if ($el.data('selectpicker') || $el.next('.bootstrap-select').length) {
                            $el.selectpicker('refresh');
                        }
                    }
                } catch (e) {}
            }

            function fetchJsonCached(cache, url, onSuccess, onError) {
                if (Object.prototype.hasOwnProperty.call(cache, url)) {
                    onSuccess(cache[url]);
                    return;
                }
                if (window.jQuery && typeof jQuery.getJSON === 'function') {
                    jQuery.getJSON(url)
                        .done(function (data) {
                            var list = Array.isArray(data) ? data : [];
                            cache[url] = list;
                            onSuccess(list);
                        })
                        .fail(function () {
                            if (typeof onError === 'function') onError();
                        });
                } else if (typeof window.fetch === 'function') {
                    window.fetch(url, { headers: { 'Accept': 'application/json' } })
                        .then(function (r) { return r.ok ? r.json() : []; })
                        .then(function (data) {
                            var list = Array.isArray(data) ? data : [];
                            cache[url] = list;
                            onSuccess(list);
                        })
                        .catch(function () {
                            if (typeof onError === 'function') onError();
                        });
                }
            }

            function getPlaceholderText(selectEl, fallback) {
                if (!selectEl) return fallback;
                var explicit = selectEl.getAttribute('data-placeholder');
                if (explicit) return explicit;
                if (selectEl.options && selectEl.options.length > 0 && selectEl.options[0].value === '') {
                    return selectEl.options[0].text || fallback;
                }
                return fallback;
            }

            function resetCitySelect(cityEl, message) {
                if (!cityEl) return;
                var label = message || cityEl.getAttribute('data-placeholder-empty') || 'Selecciona un departamento...';
                cityEl.innerHTML = '<option value="">' + escapeHtml(label) + '</option>';
                cityEl.value = '';
                refreshSelectUI(cityEl);
            }

            function loadCitiesForSelect(cityEl, stateCode, preselectCity) {
                if (!cityEl) return;
                var cleanState = String(stateCode || '').trim();
                var myReq = ++reqCounter;
                cityEl._cmiCityReq = myReq;

                if (!cleanState) {
                    resetCitySelect(cityEl);
                    return;
                }

                cityEl.innerHTML = '<option value="">Cargando ciudades...</option>';
                cityEl.value = '';
                refreshSelectUI(cityEl);

                var url = '{{ url("public-cities") }}/' + encodeURIComponent(cleanState);
                fetchJsonCached(
                    citiesCache,
                    url,
                    function (rows) {
                        if (cityEl._cmiCityReq !== myReq) return;
                        var activePlaceholder = cityEl.getAttribute('data-placeholder-loaded') || 'Todas las ciudades';
                        var html = '';
                        if (rows.length > 0) {
                            html = '<option value="">' + escapeHtml(activePlaceholder) + '</option>';
                            for (var i = 0; i < rows.length; i++) {
                                html += '<option value="' + escapeHtml(rows[i].city_code) + '">' + escapeHtml(rows[i].city_name) + '</option>';
                            }
                        } else {
                            html = '<option value="">Sin ciudades registradas</option>';
                        }
                        cityEl.innerHTML = html;
                        if (preselectCity) {
                            cityEl.value = String(preselectCity);
                            if (cityEl.value !== String(preselectCity)) {
                                cityEl.value = '';
                            }
                        } else {
                            cityEl.value = '';
                        }
                        refreshSelectUI(cityEl);
                    },
                    function () {
                        if (cityEl._cmiCityReq !== myReq) return;
                        resetCitySelect(cityEl, 'No se pudieron cargar las ciudades');
                    }
                );
            }

            function loadStatesForSelect(stateEl, cityEl, countryCode, preselectState, preselectCity, fallbackHtml) {
                if (!stateEl) return;
                var cleanCountry = String(countryCode || '').trim();
                var statePlaceholder = stateEl._cmiStatePlaceholder || getPlaceholderText(stateEl, 'Departamento');
                var myReq = ++reqCounter;
                stateEl._cmiStateReq = myReq;

                if (!cleanCountry) {
                    if (fallbackHtml) {
                        stateEl.innerHTML = fallbackHtml;
                        stateEl.value = '';
                        refreshSelectUI(stateEl);
                        if (cityEl) resetCitySelect(cityEl);
                        return;
                    }
                    cleanCountry = 'COL';
                }

                stateEl.innerHTML = '<option value="">Cargando departamentos...</option>';
                stateEl.value = '';
                refreshSelectUI(stateEl);
                if (cityEl) resetCitySelect(cityEl);

                var url = '{{ url("public-states") }}/' + encodeURIComponent(cleanCountry);
                fetchJsonCached(
                    statesCache,
                    url,
                    function (rows) {
                        if (stateEl._cmiStateReq !== myReq) return;
                        var html = '<option value="">' + escapeHtml(statePlaceholder) + '</option>';
                        if (rows.length > 0) {
                            for (var i = 0; i < rows.length; i++) {
                                html += '<option value="' + escapeHtml(rows[i].state_code) + '">' + escapeHtml(rows[i].state_name) + '</option>';
                            }
                        } else {
                            html = '<option value="">Sin departamentos registrados</option>';
                        }
                        stateEl.innerHTML = html;
                        if (preselectState) {
                            stateEl.value = String(preselectState);
                        } else {
                            stateEl.value = '';
                        }
                        refreshSelectUI(stateEl);

                        if (cityEl) {
                            if (stateEl.value) {
                                loadCitiesForSelect(cityEl, stateEl.value, preselectCity || '');
                            } else {
                                resetCitySelect(cityEl);
                            }
                        }
                    },
                    function () {
                        if (stateEl._cmiStateReq !== myReq) return;
                        stateEl.innerHTML = '<option value="">' + escapeHtml(statePlaceholder) + '</option>';
                        stateEl.value = '';
                        refreshSelectUI(stateEl);
                        if (cityEl) resetCitySelect(cityEl);
                    }
                );
            }

            function bindGeoScope(scopeEl) {
                if (!scopeEl || scopeEl.getAttribute('data-cmi-geo-manual') === '1') return;

                var countryEl = scopeEl.querySelector('select[name="country_id"], select[name="country_code"]');
                var stateEl = scopeEl.querySelector('select[name="state_id"], select[name="state_code"]');
                var cityEl = scopeEl.querySelector('select[name="city_id"], select[name="city_code"]');

                if (!stateEl || (!cityEl && !countryEl)) return;

                if (!scopeEl._cmiGeoBound) {
                    scopeEl._cmiGeoBound = true;
                    stateEl._cmiStatePlaceholder = getPlaceholderText(stateEl, 'Departamento');
                    var initialStatesHtml = stateEl.options.length > 1 ? stateEl.innerHTML : null;

                    var onCountryChange = function () {
                        var cVal = String(countryEl.value || '').trim();
                        loadStatesForSelect(stateEl, cityEl, cVal, '', '', initialStatesHtml);
                    };

                    var onStateChange = function () {
                        var sVal = String(stateEl.value || '').trim();
                        loadCitiesForSelect(cityEl, sVal, '');
                    };

                    if (countryEl) {
                        if (window.jQuery) {
                            jQuery(countryEl).on('change.cmigeo', onCountryChange);
                        } else {
                            countryEl.addEventListener('change', onCountryChange);
                        }
                    }

                    if (cityEl) {
                        if (window.jQuery) {
                            jQuery(stateEl).on('change.cmigeo', onStateChange);
                        } else {
                            stateEl.addEventListener('change', onStateChange);
                        }
                    }

                    scopeEl._cmiInitialStatesHtml = initialStatesHtml;
                }

                // Sincronizar estado inicial (carga normal o BFcache del navegador)
                var preCountry = countryEl ? String(countryEl.value || countryEl.getAttribute('data-selected') || '').trim() : '';
                var preState = String(stateEl.value || stateEl.getAttribute('data-selected') || '').trim();
                var preCity = cityEl ? String(cityEl.getAttribute('data-selected') || '').trim() : '';

                if (stateEl.options.length <= 1) {
                    loadStatesForSelect(stateEl, cityEl, preCountry || 'COL', preState, preCity, null);
                } else if (cityEl) {
                    if (preState) {
                        if (stateEl.value !== preState) {
                            stateEl.value = preState;
                            refreshSelectUI(stateEl);
                        }
                        loadCitiesForSelect(cityEl, preState, preCity);
                    } else {
                        resetCitySelect(cityEl);
                    }
                }
            }

            function initAllCmiGeoCascades() {
                var forms = document.querySelectorAll('form, [data-cmi-geo-scope]');
                for (var i = 0; i < forms.length; i++) {
                    bindGeoScope(forms[i]);
                }
            }

            if (window.jQuery) {
                jQuery(function () {
                    initAllCmiGeoCascades();
                    setTimeout(function () {
                        var selects = document.querySelectorAll('select[name="country_id"], select[name="country_code"], select[name="state_id"], select[name="state_code"], select[name="city_id"], select[name="city_code"]');
                        for (var i = 0; i < selects.length; i++) {
                            refreshSelectUI(selects[i]);
                        }
                    }, 180);
                });
            } else {
                document.addEventListener('DOMContentLoaded', initAllCmiGeoCascades);
            }

            window.addEventListener('pageshow', function (evt) {
                if (evt && evt.persisted) {
                    initAllCmiGeoCascades();
                }
            });
        })();
    </script>
    @yield('foot')
