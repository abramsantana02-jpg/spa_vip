// Coordenadas de Manzanillo, Colima - Colonia Miramar
const latitud = 19.0567;
const longitud = -104.3226;

// Inicializar el mapa cuando el DOM está listo
document.addEventListener('DOMContentLoaded', function() {
    // Crear el mapa
    const mapa = L.map('mapa').setView([latitud, longitud], 15);

    // Agregar capas de OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(mapa);

    // Crear un icono personalizado
    const miIcono = L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-violet.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        shadowSize: [41, 41]
    });

    // Agregar marcador
    L.marker([latitud, longitud], { icon: miIcono }).addTo(mapa)
        .bindPopup('<b>Masajes Profesionales</b><br>Colonia Miramar, Número 15<br>Manzanillo, Colima<br><a href="tel:+523145762908">📞 +52 314 576 2908</a>')
        .openPopup();

    // Agregar círculo alrededor del marcador
    L.circle([latitud, longitud], {
        color: '#9b59b6',
        fillColor: '#9b59b6',
        fillOpacity: 0.1,
        radius: 200
    }).addTo(mapa);
});
