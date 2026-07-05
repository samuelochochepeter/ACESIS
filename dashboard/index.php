<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_login();

$total = $pdo->query("SELECT COUNT(*) FROM incidents")->fetchColumn();
$pending = $pdo->query("SELECT COUNT(*) FROM incidents WHERE status='pending'")->fetchColumn();
$critical = $pdo->query("SELECT COUNT(*) FROM incidents WHERE risk_level='critical'")->fetchColumn();
$resolved = $pdo->query("SELECT COUNT(*) FROM incidents WHERE status='resolved'")->fetchColumn();

$recent = $pdo->query("
    SELECT i.*, c.category_name, w.ward_name, v.village_name
    FROM incidents i
    LEFT JOIN incident_categories c ON i.category_id = c.id
    LEFT JOIN wards w ON i.ward_id = w.id
    LEFT JOIN villages v ON i.village_id = v.id
    ORDER BY i.created_at DESC
    LIMIT 5
")->fetchAll();
?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid py-4">
    <h2 class="section-title mb-4">Security Intelligence Dashboard</h2>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card card-stat p-4">
                <h6>Total Reports</h6>
                <h2><?php echo $total; ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-stat p-4">
                <h6>Pending Reports</h6>
                <h2 class="text-warning"><?php echo $pending; ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-stat p-4">
                <h6>Critical Alerts</h6>
                <h2 class="text-danger"><?php echo $critical; ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-stat p-4">
                <h6>Resolved Cases</h6>
                <h2 class="text-success"><?php echo $resolved; ?></h2>
            </div>
        </div>
    </div>

    <div class="card card-stat p-4">
        <div class="d-flex justify-content-between mb-3">
            <h4>Recent Incident Reports</h4>
            <a href="incidents.php" class="btn btn-primary btn-sm">View All</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Tracking Code</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Location</th>
                        <th>Risk</th>
                        <th>Status</th>
                        <th>Date Reported</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['tracking_code']); ?></td>
                            <td>
                                <a href="incident-view.php?id=<?php echo $row['id']; ?>">
                                    <?php echo htmlspecialchars($row['title']); ?>
                                </a>
                            </td>
                            <td><?php echo htmlspecialchars($row['category_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['ward_name'] . ' / ' . $row['village_name']); ?></td>
                            <td><?php echo risk_badge($row['risk_level']); ?></td>
                            <td><?php echo status_badge($row['status']); ?></td>
                            <td><?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (count($recent) === 0): ?>
                        <tr>
                            <td colspan="7" class="text-center">No incident reports yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>