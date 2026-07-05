<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_login();
?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid py-4">
    <h2 class="section-title mb-4">AI-Style Threat Prediction Dashboard</h2>

    <div class="alert alert-info">
        This module uses rule-based intelligence to estimate community threat levels based on incident category,
        time of report, risk score, and repeated reports from the same ward.
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-12">
            <div class="card card-stat p-4">
                <h5>Community Hotspot Ranking</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="hotspotTable">
                        <thead class="table-dark">
                            <tr>
                                <th>Ward</th>
                                <th>Total Reports</th>
                                <th>Average Risk Score</th>
                                <th>High/Critical Reports</th>
                                <th>Predicted Threat Level</th>
                                <th>Recommended Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="6" class="text-center">Loading prediction data...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function actionForLevel(level) {
    if (level === 'Critical') {
        return 'Immediate patrol deployment and emergency notification recommended.';
    }
    if (level === 'High') {
        return 'Increase monitoring and verify recent reports from this ward.';
    }
    if (level === 'Medium') {
        return 'Monitor trend and maintain community awareness.';
    }
    return 'Normal monitoring recommended.';
}

function badgeForLevel(level) {
    if (level === 'Critical') return '<span class="badge bg-danger">Critical</span>';
    if (level === 'High') return '<span class="badge bg-warning text-dark">High</span>';
    if (level === 'Medium') return '<span class="badge bg-info text-dark">Medium</span>';
    return '<span class="badge bg-success">Low</span>';
}

fetch('../api/risk-prediction.php')
    .then(response => response.json())
    .then(data => {
        let tbody = document.querySelector('#hotspotTable tbody');
        tbody.innerHTML = '';

        if (data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center">No prediction data available.</td></tr>';
            return;
        }

        data.forEach(row => {
            let tr = document.createElement('tr');

            tr.innerHTML = `
                <td>${row.ward_name}</td>
                <td>${row.total_reports}</td>
                <td>${parseInt(row.avg_risk_score || 0)} / 100</td>
                <td>${row.high_risk_reports}</td>
                <td>${badgeForLevel(row.threat_level)}</td>
                <td>${actionForLevel(row.threat_level)}</td>
            `;

            tbody.appendChild(tr);
        });
    });
</script>

<?php include '../includes/footer.php'; ?>