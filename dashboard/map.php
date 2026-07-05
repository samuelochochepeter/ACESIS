<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_role(['admin','security_agency','vigilante','village_chief']);

include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <h2 class="section-title mb-4">Threat Map / Incident Map</h2>

    <div class="card card-stat p-3">
        <div id="map" style="height: 520px;"></div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    var map = L.map('map').setView([7.85, 7.92], 10);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: 'OpenStreetMap'
    }).addTo(map);

    fetch('/ACESIS/api/map-data.php')
        .then(res => res.json())
        .then(data => {
            data.forEach(item => {
                if (item.latitude && item.longitude) {
                    let color = 'green';

                    if (item.risk_level === 'critical') color = 'red';
                    else if (item.risk_level === 'high') color = 'orange';
                    else if (item.risk_level === 'medium') color = 'blue';

                    let marker = L.circleMarker([item.latitude, item.longitude], {
                        radius: 9,
                        color: color,
                        fillColor: color,
                        fillOpacity: 0.8
                    }).addTo(map);

                    marker.bindPopup(`
                        <strong>${item.title}</strong><br>
                        Tracking: ${item.tracking_code}<br>
                        Category: ${item.category_name}<br>
                        Risk: ${item.risk_level}<br>
                        Status: ${item.status}<br>
                        <a href="/ACESIS/dashboard/incident-view.php?id=${item.id}">View Incident</a>
                    `);
                }
            });
        });
});
</script>

<?php include '../includes/footer.php'; ?>