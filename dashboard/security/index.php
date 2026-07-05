<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_once '../../includes/auth.php';

require_role(['security_agency']);

$highRisk = $pdo->query("SELECT COUNT(*) FROM incidents WHERE risk_level IN ('critical','high')")->fetchColumn();
$investigating = $pdo->query("SELECT COUNT(*) FROM incidents WHERE status='investigating'")->fetchColumn();
$verified = $pdo->query("SELECT COUNT(*) FROM incidents WHERE status='verified'")->fetchColumn();

include '../../includes/header.php';
?>

<div class="container-fluid py-4">
    <h2 class="section-title mb-4">Security Agency Dashboard</h2>

    <div class="row g-4">
        <div class="col-md-4"><div class="card card-stat p-4"><h6>High/Critical Reports</h6><h2 class="text-danger"><?= $highRisk ?></h2></div></div>
        <div class="col-md-4"><div class="card card-stat p-4"><h6>Investigating</h6><h2 class="text-warning"><?= $investigating ?></h2></div></div>
        <div class="col-md-4"><div class="card card-stat p-4"><h6>Verified Reports</h6><h2 class="text-primary"><?= $verified ?></h2></div></div>
    </div>

    <div class="card card-stat p-4 mt-4">
        <h4>Security Agency Workflow</h4>
        <p>Security agencies review verified and high-risk reports, add investigation notes, and coordinate response actions.</p>

        <a href="/ACESIS/dashboard/incidents.php" class="btn btn-danger">View Incidents</a>
        <a href="/ACESIS/dashboard/map.php" class="btn btn-primary">Threat Map</a>
        <a href="/ACESIS/dashboard/risk-prediction.php" class="btn btn-dark">Risk Prediction</a>
        <a href="/ACESIS/dashboard/my-assigned.php" class="btn btn-secondary">Assigned Cases</a>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>