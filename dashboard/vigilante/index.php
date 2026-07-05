<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_once '../../includes/auth.php';

require_role(['vigilante']);

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT COUNT(*) FROM incidents WHERE assigned_to = ?");
$stmt->execute([$user_id]);
$assigned = $stmt->fetchColumn();

include '../../includes/header.php';
?>

<div class="container-fluid py-4">
    <h2 class="section-title mb-4">Vigilante Response Dashboard</h2>

    <div class="row g-4">
        <div class="col-md-4"><div class="card card-stat p-4"><h6>Assigned Incidents</h6><h2 class="text-danger"><?= $assigned ?></h2></div></div>
    </div>

    <div class="card card-stat p-4 mt-4">
        <h4>Vigilante Field Response</h4>
        <p>Vigilante users view assigned local incidents, provide field updates, and support community-level response.</p>

        <a href="/ACESIS/dashboard/my-assigned.php" class="btn btn-danger">My Assigned Incidents</a>
        <a href="/ACESIS/dashboard/map.php" class="btn btn-primary">Incident Map</a>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>