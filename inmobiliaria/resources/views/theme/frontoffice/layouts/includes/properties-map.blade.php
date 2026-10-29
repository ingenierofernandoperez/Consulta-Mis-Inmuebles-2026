<section id="properties-map-section" class="block" style="background: red; padding: 50px;">
    <div class="container">
        <h1>¡Hola! Aquí debería estar el mapa. Si ves este texto, el archivo sí está cargando.</h1>
        <header class="section-title"><h2>Mapa de Inmuebles disponibles</h2></header>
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
                <div id="home-properties-map" style="height: 500px; width: 100%; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); z-index: 1;"></div>
            </div>
        </div>
    </div>
</section>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function() {
        // Recuperar las propiedades enviadas desde el controlador
        var properties = {!! json_encode($properties) !!};

        // Coordenadas predeterminadas (ej: Bogotá)
        var defaultLocation = [4.6097100, -74.0817500];
        if (properties.length > 0 && properties[0].latitude && properties[0].longitude) {
            defaultLocation = [parseFloat(properties[0].latitude), parseFloat(properties[0].longitude)];
        }

        var map = L.map('home-properties-map', {
            scrollWheelZoom: false
        }).setView(defaultLocation, 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Iconos SVG personalizados para los pines
        var createIcon = function(color) {
            var svgHtml = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="36" height="36">
                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"
                fill="${color}" stroke="black" stroke-width="1"/>
            </svg>`;
            return L.divIcon({
                html: svgHtml,
                className: 'custom-leaflet-marker',
                iconSize: [36, 36],
                iconAnchor: [18, 36],
                popupAnchor: [0, -36]
            });
        };

        var pineGreenIcon = createIcon('#01796F'); // Verde Pino
        var yellowIcon = createIcon('#FFD700');    // Amarillo

        var bounds = [];
        var markersAdded = false;

        properties.forEach(function(property) {
            if (property.latitude && property.longitude) {
                var latLng = [parseFloat(property.latitude), parseFloat(property.longitude)];

                // Arriendo = 1 (Verde Pino), Venta = 2 (Amarillo)
                var markerIcon = (property.status_id == 1) ? pineGreenIcon : yellowIcon;

                var marker = L.marker(latLng, { icon: markerIcon, title: property.title }).addTo(map);

                bounds.push(latLng);
                markersAdded = true;

                // Contenido del InfoWindow/Popup
                var contentString = '<div style="max-width: 200px;">' +
                    '<h5>' + (property.title ? property.title : 'Inmueble') + '</h5>' +
                    '<p>' + (property.address ? property.address : '') + '</p>' +
                    '<a href="/detalle-de-inmueble/' + property.slug + '" style="color: #01796F; font-weight: bold;">Ver Detalles</a>' +
                    '</div>';

                marker.bindPopup(contentString);
            }
        });

        if (markersAdded) {
            map.fitBounds(bounds, { padding: [30, 30] });
        }
    });
</script>
