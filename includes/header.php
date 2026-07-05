<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$base = "/ACESIS/";

require_once __DIR__ . '/auth.php';

$notification_count = 0;

if (isset($_SESSION['user_id'])) {
    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/functions.php';
    $notification_count = get_unread_notification_count($pdo, $_SESSION['user_id']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ACESIS - Agatu Community Early Warning System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo $base; ?>assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo $base; ?>index.php">ACESIS</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item"><a href="<?php echo $base; ?>index.php" class="nav-link">Home</a></li>
                <li class="nav-item"><a href="<?php echo $base; ?>about.php" class="nav-link">About</a></li>
                <li class="nav-item"><a href="<?php echo $base; ?>security-tips.php" class="nav-link">Security Tips</a></li>
                <li class="nav-item"><a href="<?php echo $base; ?>emergency.php" class="nav-link">Emergency Contacts</a></li>

                <?php if (isset($_SESSION['user_id'])): ?>

                    <li class="nav-item">
                        <a href="<?php echo dashboard_by_role($_SESSION['role']); ?>" class="nav-link">
                            Dashboard
                        </a>
                    </li>

                    <?php if ($_SESSION['role'] === 'citizen'): ?>
                        <li class="nav-item"><a href="<?php echo $base; ?>report.php" class="nav-link">Report</a></li>
                        <li class="nav-item"><a href="<?php echo $base; ?>track.php" class="nav-link">Track</a></li>
                    <?php endif; ?>

                    <?php if (in_array($_SESSION['role'], ['admin','security_agency','village_chief'])): ?>
                        <li class="nav-item"><a href="<?php echo $base; ?>dashboard/incidents.php" class="nav-link">Incidents</a></li>
                        <li class="nav-item"><a href="<?php echo $base; ?>dashboard/map.php" class="nav-link">Map</a></li>
                        <li class="nav-item"><a href="<?php echo $base; ?>dashboard/analytics.php" class="nav-link">Analytics</a></li>
                        <li class="nav-item"><a href="<?php echo $base; ?>dashboard/risk-prediction.php" class="nav-link">Risk</a></li>
                    <?php endif; ?>

                    <?php if ($_SESSION['role'] === 'vigilante'): ?>
                        <li class="nav-item"><a href="<?php echo $base; ?>dashboard/my-assigned.php" class="nav-link">Assigned</a></li>
                        <li class="nav-item"><a href="<?php echo $base; ?>dashboard/map.php" class="nav-link">Map</a></li>
                    <?php endif; ?>

                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li class="nav-item"><a href="<?php echo $base; ?>dashboard/users.php" class="nav-link">Users</a></li>
                        <li class="nav-item"><a href="<?php echo $base; ?>dashboard/audit-logs.php" class="nav-link">Audit</a></li>
                    <?php endif; ?>

                    <li class="nav-item">
                        <a href="<?php echo $base; ?>dashboard/notifications.php" class="nav-link">
                            Notifications
                            <?php if ($notification_count > 0): ?>
                                <span class="badge bg-danger"><?php echo $notification_count; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>

                    <li class="nav-item"><a href="<?php echo $base; ?>demo.php" class="nav-link">Demo</a></li>
                    <li class="nav-item"><a href="<?php echo $base; ?>logout.php" class="nav-link">Logout</a></li>

                <?php else: ?>

                    <li class="nav-item"><a href="<?php echo $base; ?>report.php" class="nav-link">Report Incident</a></li>
                    <li class="nav-item"><a href="<?php echo $base; ?>track.php" class="nav-link">Track Report</a></li>
                    <li class="nav-item"><a href="<?php echo $base; ?>demo.php" class="nav-link">Demo</a></li>
                    <li class="nav-item"><a href="<?php echo $base; ?>login.php" class="nav-link">Login</a></li>
                    <li class="nav-item"><a href="<?php echo $base; ?>register.php" class="nav-link">Register</a></li>

                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>