<section id="properties-map-section" class="block">
    <div class="container">
        <header class="section-title center"><h2 class="green-text">Mapa de Inmuebles disponibles</h2></header>
        <div class="row">
            <div class="col-md-12">
                <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
                <style>
                    .custom-leaflet-marker {
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        background: transparent;
                        border: none;
                    }
                </style>
                <div id="home-properties-map" style="height: 500px; width: 100%; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); z-index: 1; border: 1px solid #eaeaea;"></div>
            </div>
        </div>
    </div>
</section>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function() {
        try {
            // Recuperar las propiedades enviadas desde el controlador de forma segura
            var properties = @json($properties);

            // Coordenadas predeterminadas (Centro de Colombia aprox)
            var defaultLocation = [4.570868, -74.297333];

            var map = L.map('home-properties-map', {
                scrollWheelZoom: true,
                zoomControl: true // Habilita controles de zoom +/-
            }).setView(defaultLocation, 16); // Zoom inicial a 16

            // Agrega control de escala
            L.control.scale({position: 'bottomleft', metric: true, imperial: false}).addTo(map);

            // Capa base con un estilo un poco más limpio y detallado (OpenStreetMap estandar)
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 19
            }).addTo(map);

            // Iconos SVG personalizados para los pines
            var createIcon = function(color) {
                var svgHtml = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="36" height="36">' +
                    '<path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" ' +
                    'fill="' + color + '" stroke="#fff" stroke-width="2"/>' + // Borde blanco para resaltar
                '</svg>';
                return L.divIcon({
                    html: svgHtml,
                    className: 'custom-leaflet-marker',
                    iconSize: [36, 36],
                    iconAnchor: [18, 36],
                    popupAnchor: [0, -36]
                });
            };

            var pineGreenIcon = createIcon('#01796F'); // Verde Pino (Arriendo)
            var yellowIcon = createIcon('#FFD700');    // Amarillo (Venta)

            var bounds = [];
            var markersAdded = false;

            // Limites aproximados de Colombia para filtrar basura geográfica (como coordenadas en la India)
            var minLat = -4.3, maxLat = 13.5;
            var minLng = -82.0, maxLng = -66.8;

            if (properties && Array.isArray(properties)) {
                properties.forEach(function(property) {
                    // Filtramos explícitamente: SOLO estado 1 (Arriendo) y 2 (Venta)
                    if (property.status_id != 1 && property.status_id != 2) {
                        return; // Continuar con la siguiente iteración
                    }

                    var lat = parseFloat(property.latitude);
                    var lng = parseFloat(property.longitude);

                    // Validar si las coordenadas son números válidos y están dentro de Colombia
                    if (!isNaN(lat) && !isNaN(lng)) {
                        if (lat >= minLat && lat <= maxLat && lng >= minLng && lng <= maxLng) {
                            var latLng = [lat, lng];

                            // Arriendo = 1 (Verde Pino), Venta = 2 (Amarillo)
                            var markerIcon = (property.status_id == 1) ? pineGreenIcon : yellowIcon;

                            var marker = L.marker(latLng, { icon: markerIcon, title: property.title }).addTo(map);

                            bounds.push(latLng);
                            markersAdded = true;

                            // Contenido del InfoWindow/Popup más estético (sin usar h5 para evitar conflictos con el CSS global)
                            var precio = property.rental_price ? property.rental_price : (property.sale_price ? property.sale_price : '');
                            // Formatear precio de manera simple si existe
                            if (precio) precio = '$' + parseFloat(precio).toLocaleString('es-CO');

                            var tipoTexto = property.status_id == 1 ? 'Arriendo' : 'Venta';
                            var colorTexto = property.status_id == 1 ? '#01796F' : '#d4af37'; // Ajuste color Venta

                            var contentString = '<div style="width: 210px; font-family: Arial, sans-serif; padding-top: 2px;">' +
                                '<div style="font-size: 14px; font-weight: bold; color: #222; line-height: 1.3; margin-bottom: 8px; padding-right: 15px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">' + (property.title ? property.title : 'Inmueble') + '</div>' +
                                '<div style="margin-bottom: 8px; display: flex; align-items: center; gap: 8px;">' +
                                    '<span style="padding:3px 6px; border-radius:3px; background:'+colorTexto+'; color:#fff; font-size:11px; font-weight:bold;">' + tipoTexto + '</span>' +
                                    (precio ? '<span style="font-weight:bold; color:#01796F; font-size:13px;">' + precio + '</span>' : '') +
                                '</div>' +
                                '<div style="font-size:11px; color:#666; margin-bottom: 12px; line-height:1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">' + (property.address ? property.address : '') + '</div>' +
                                '<a href="/detalle-de-inmueble/' + property.slug + '" style="display:block; text-align:center; padding: 7px; background: #01796F; color: white; border-radius: 4px; text-decoration: none; font-weight: bold; font-size: 12px; border: 1px solid #01796F;">Ver Detalles</a>' +
                                '</div>';

                            marker.bindPopup(contentString);
                        }
                    }
                });
            }

            if (markersAdded) {
                // Hacemos que el mapa encuadre todas las propiedades visibles en Colombia.
                // maxZoom: 16 para acercarlo mucho más como lo solicitaste.
                map.fitBounds(bounds, { padding: [40, 40], maxZoom: 16 });
            }
        } catch (e) {
            console.error("Error inicializando el mapa: ", e);
            document.getElementById('home-properties-map').innerHTML = '<div style="padding:20px; color:red;">Error cargando el mapa.</div>';
        }
    });
</script>
