<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_once '../../includes/auth.php';

require_role(['admin']);

$total = $pdo->query("SELECT COUNT(*) FROM incidents")->fetchColumn();
$pending = $pdo->query("SELECT COUNT(*) FROM incidents WHERE status='pending'")->fetchColumn();
$critical = $pdo->query("SELECT COUNT(*) FROM incidents WHERE risk_level='critical'")->fetchColumn();
$users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

include '../../includes/header.php';
?>

<div class="container-fluid py-4">
    <h2 class="section-title mb-4">Admin Control Dashboard</h2>

    <div class="row g-4">
        <div class="col-md-3"><div class="card card-stat p-4"><h6>Total Incidents</h6><h2><?= $total ?></h2></div></div>
        <div class="col-md-3"><div class="card card-stat p-4"><h6>Pending Reports</h6><h2 class="text-warning"><?= $pending ?></h2></div></div>
        <div class="col-md-3"><div class="card card-stat p-4"><h6>Critical Alerts</h6><h2 class="text-danger"><?= $critical ?></h2></div></div>
        <div class="col-md-3"><div class="card card-stat p-4"><h6>Total Users</h6><h2 class="text-primary"><?= $users ?></h2></div></div>
    </div>

    <div class="card card-stat p-4 mt-4">
        <h4>Admin Responsibilities</h4>
        <p>The administrator manages users, assigns incidents, reviews analytics, monitors audit logs, and oversees the entire ACESIS system.</p>

        <a href="/ACESIS/dashboard/incidents.php" class="btn btn-danger">Manage Incidents</a>
        <a href="/ACESIS/dashboard/users.php" class="btn btn-primary">Manage Users</a>
        <a href="/ACESIS/dashboard/analytics.php" class="btn btn-dark">Analytics</a>
        <a href="/ACESIS/dashboard/audit-logs.php" class="btn btn-secondary">Audit Logs</a>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>