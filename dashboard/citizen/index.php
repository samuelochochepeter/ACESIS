<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_once '../../includes/auth.php';

require_role(['citizen']);

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT COUNT(*) FROM incidents WHERE reporter_id = ?");
$stmt->execute([$user_id]);
$myReports = $stmt->fetchColumn();

include '../../includes/header.php';
?>

<div class="container-fluid py-4">
    <h2 class="section-title mb-4">Citizen Dashboard</h2>

    <div class="row g-4">
        <div class="col-md-4"><div class="card card-stat p-4"><h6>My Reports</h6><h2 class="text-primary"><?= $myReports ?></h2></div></div>
    </div>

    <div class="card card-stat p-4 mt-4">
        <h4>Community Reporting Portal</h4>
        <p>Citizens can submit reports, track incident progress, and view emergency contacts.</p>

        <a href="/ACESIS/report.php" class="btn btn-danger">Report Incident</a>
        <a href="/ACESIS/track.php" class="btn btn-primary">Track Report</a>
        <a href="/ACESIS/emergency.php" class="btn btn-secondary">Emergency Contacts</a>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>