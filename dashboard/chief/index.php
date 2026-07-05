<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_once '../../includes/auth.php';

require_role(['village_chief']);

$total = $pdo->query("SELECT COUNT(*) FROM incidents")->fetchColumn();
$pending = $pdo->query("SELECT COUNT(*) FROM incidents WHERE status='pending'")->fetchColumn();

include '../../includes/header.php';
?>

<div class="container-fluid py-4">
    <h2 class="section-title mb-4">Village Chief / Traditional Leader Dashboard</h2>

    <div class="row g-4">
        <div class="col-md-6"><div class="card card-stat p-4"><h6>Community Reports</h6><h2><?= $total ?></h2></div></div>
        <div class="col-md-6"><div class="card card-stat p-4"><h6>Pending Verification</h6><h2 class="text-warning"><?= $pending ?></h2></div></div>
    </div>

    <div class="card card-stat p-4 mt-4">
        <h4>Traditional Leader Workflow</h4>
        <p>Village chiefs help verify community intelligence, add local context, and escalate serious reports to security agencies.</p>

        <a href="/ACESIS/dashboard/incidents.php" class="btn btn-danger">View Community Reports</a>
        <a href="/ACESIS/dashboard/map.php" class="btn btn-primary">Community Map</a>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>