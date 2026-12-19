<section id="properties-map-section" class="cmi-band cmi-band-soft">
    <div class="cmi-fluid">
        <div class="cmi-sec-header">
            <div class="cmi-sec-title-group">
                <div class="cmi-sec-badge"><i class="fa fa-map-marker"></i></div>
                <div>
                    <div class="cmi-sec-heading-row">
                        <h2>Mapa de Inmuebles Disponibles</h2>
                    </div>
                    <p class="cmi-sec-sub">Explora la ubicación exacta de nuestras propiedades activas en arriendo y venta.</p>
                </div>
            </div>
            <div class="cmi-map-legend">
                <span class="cmi-legend-item"><span class="cmi-dot cmi-dot-rent"></span> En Arriendo</span>
                <span class="cmi-legend-item"><span class="cmi-dot cmi-dot-sale"></span> En Venta</span>
                <span class="cmi-legend-item"><span class="cmi-dot cmi-dot-dual"></span> Venta y Arriendo</span>
            </div>
        </div>

        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
            integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
        <style>
            .custom-leaflet-marker {
                display: flex;
                align-items: center;
                justify-content: center;
                background: transparent;
                border: none;
            }
            .cmi-dot-dual {
                background: #0284c7 !important;
            }
        </style>
        <div class="cmi-map-shell">
            <div id="home-properties-map"></div>
        </div>
    </div>
</section>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function() {
        try {
            var properties = @json($properties);
            var defaultLocation = [4.438889, -75.232222];

            var map = L.map('home-properties-map', {
                scrollWheelZoom: false,
                zoomControl: true
            }).setView(defaultLocation, 13);

            L.control.scale({ position: 'bottomleft', metric: true, imperial: false }).addTo(map);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 19
            }).addTo(map);

            var createIcon = function(color) {
                var svgHtml = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="36" height="36">' +
                    '<path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" ' +
                    'fill="' + color + '" stroke="#fff" stroke-width="2"/>' +
                    '</svg>';
                return L.divIcon({
                    html: svgHtml,
                    className: 'custom-leaflet-marker',
                    iconSize: [36, 36],
                    iconAnchor: [18, 36],
                    popupAnchor: [0, -36]
                });
            };

            var pineGreenIcon = createIcon('#1b5e20');
            var yellowIcon = createIcon('#eab308');
            var dualBlueIcon = createIcon('#0284c7');

            var rentalStatusIds = @json(\App\Models\Property::rentalStatusIds());
            var saleStatusIds = @json(\App\Models\Property::saleStatusIds());
            var dualStatusIds = @json(\App\Models\Property::dualStatusIds());
            var publishableStatusIds = @json(\App\Models\Property::publishableStatusIds());

            var bounds = [];
            var markersAdded = false;
            var minLat = -4.3, maxLat = 13.5;
            var minLng = -82.0, maxLng = -66.8;

            if (properties && Array.isArray(properties)) {
                properties.forEach(function(property) {
                    var sid = parseInt(property.status_id, 10);
                    if (publishableStatusIds.indexOf(sid) === -1) {
                        return;
                    }
                    var lat = parseFloat(property.latitude);
                    var lng = parseFloat(property.longitude);

                    if (!isNaN(lat) && !isNaN(lng)) {
                        if (lat >= minLat && lat <= maxLat && lng >= minLng && lng <= maxLng) {
                            var latLng = [lat, lng];
                            var isDual = dualStatusIds.indexOf(sid) !== -1;
                            var isRental = !isDual && rentalStatusIds.indexOf(sid) !== -1;
                            var markerIcon = isDual ? dualBlueIcon : (isRental ? pineGreenIcon : yellowIcon);
                            var marker = L.marker(latLng, { icon: markerIcon, title: property.title }).addTo(map);

                            bounds.push(latLng);
                            markersAdded = true;

                            var saleNum = parseFloat(property.sale_price || 0);
                            var rentNum = parseFloat(property.rental_price || 0);
                            var priceHtml = '';
                            if (isDual) {
                                var parts = [];
                                if (saleNum > 0) parts.push('<div style="font-weight:800; color:#1d4ed8; font-size:12.5px;">Venta: $' + saleNum.toLocaleString('es-CO') + '</div>');
                                if (rentNum > 0) parts.push('<div style="font-weight:800; color:#1b5e20; font-size:12.5px;">Arriendo: $' + rentNum.toLocaleString('es-CO') + '/mes</div>');
                                priceHtml = parts.length ? ('<div style="width:100%;margin-top:2px;">' + parts.join('') + '</div>') : '';
                            } else {
                                var precio = (isRental && rentNum > 0)
                                    ? ('$' + rentNum.toLocaleString('es-CO') + '/mes')
                                    : (saleNum > 0 ? ('$' + saleNum.toLocaleString('es-CO')) : (rentNum > 0 ? ('$' + rentNum.toLocaleString('es-CO') + '/mes') : ''));
                                priceHtml = precio ? '<span style="font-weight:800; color:#1b5e20; font-size:13px;">' + precio + '</span>' : '';
                            }

                            var tipoTexto = isDual ? 'Venta y Arriendo' : (isRental ? 'Arriendo' : 'Venta');
                            var colorTexto = isDual ? '#0284c7' : (isRental ? '#1b5e20' : '#ca8a04');

                            var contentString = '<div style="width: 235px; font-family: inherit; padding-top: 2px;">' +
                                '<div style="font-size: 13.5px; font-weight: 800; color: #0f172a; line-height: 1.3; margin-bottom: 8px; padding-right: 12px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">' + (property.title ? property.title : 'Inmueble') + '</div>' +
                                '<div style="margin-bottom: 8px; display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">' +
                                    '<span style="padding:3px 8px; border-radius:999px; background:' + colorTexto + '; color:#fff; font-size:11px; font-weight:700;">' + tipoTexto + '</span>' +
                                    priceHtml +
                                '</div>' +
                                '<div style="font-size:11.5px; color:#64748b; margin-bottom: 12px; line-height:1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">' + (property.address ? property.address : '') + '</div>' +
                                '<a href="/detalle-de-inmueble/' + property.slug + '" style="display:block; text-align:center; padding: 8px; background: #1b5e20; color: #ffffff !important; border-radius: 8px; text-decoration: none; font-weight: 700; font-size: 12px;">Ver Detalles</a>' +
                                '</div>';

                            marker.bindPopup(contentString);
                        }
                    }
                });
            }

            if (markersAdded) {
                map.fitBounds(bounds, { padding: [40, 40], maxZoom: 15 });
            }
        } catch (e) {
            console.error("Error inicializando el mapa: ", e);
            var mapEl = document.getElementById('home-properties-map');
            if (mapEl) {
                mapEl.innerHTML = '<div style="padding:24px; color:#b91c1c; text-align:center;">Error cargando el mapa interactivo.</div>';
            }
        }
    });
</script>
