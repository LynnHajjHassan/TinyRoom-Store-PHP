/*
This file creates the interactive Leaflet map for the University of Windsor pickup location.
*/
// This waits until the HTML page is ready.
document.addEventListener('DOMContentLoaded', function () {
    const area = document.getElementById('map');
    if (!area || typeof L === 'undefined') return;
    const map = L.map('map').setView([42.3043, -83.0660], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);
    L.marker([42.3043, -83.0660]).addTo(map)
        .bindPopup('<strong>TinyRoom pickup area</strong><br>University of Windsor<br>401 Sunset Avenue')
        .openPopup();
});
