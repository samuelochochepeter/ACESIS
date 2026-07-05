<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_login();
?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title">Live Incident Map</h2>
        <a href="../report.php" class="btn btn-danger">Report New Incident</a>
    </div>

    <div class="alert alert-info">
        This map displays reported incidents that include latitude and longitude coordinates.
        Red markers represent critical/high-risk incidents, yellow markers represent medium-risk incidents,
        and green markers represent low-risk or resolved incidents.
    </div>

    <div class="card card-stat p-3">
        <div id="map"></div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    var map = L.map('map').setView([7.85, 7.92], 10);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    function markerColor(risk, status) {
        if (status === 'resolved') return 'green';
        if (risk === 'critical' || risk === 'high') return 'red';
        if (risk === 'medium') return 'orange';
        return 'green';
    }

    fetch('../api/map-data.php')
        .then(response => response.json())
        .then(data => {
            data.forEach(item => {
                if (item.latitude && item.longitude) {
                    let color = markerColor(item.risk_level, item.status);

                    let marker = L.circleMarker([item.latitude, item.longitude], {
                        radius: 9,
                        color: color,
                        fillColor: color,
                        fillOpacity: 0.8
                    }).addTo(map);

                    marker.bindPopup(`
                        <strong>${item.title}</strong><br>
                        Tracking Code: ${item.tracking_code}<br>
                        Category: ${item.category_name}<br>
                        Location: ${item.ward_name} / ${item.village_name}<br>
                        Risk: ${item.risk_level}<br>
                        Status: ${item.status}<br>
                        <a href="incident-view.php?id=${item.id}">View Details</a>
                    `);
                }
            });
        });
});
</script>

<?php include '../includes/footer.php'; ?>