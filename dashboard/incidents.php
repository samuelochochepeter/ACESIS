<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_login();

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

$where = "";
$params = [];

if ($role === 'citizen') {
    $where = "WHERE i.reporter_id = ?";
    $params[] = $user_id;
} elseif ($role === 'vigilante') {
    $where = "WHERE i.assigned_to = ?";
    $params[] = $user_id;
}

$stmt = $pdo->prepare("
    SELECT i.*, c.category_name, w.ward_name, v.village_name
    FROM incidents i
    LEFT JOIN incident_categories c ON i.category_id = c.id
    LEFT JOIN wards w ON i.ward_id = w.id
    LEFT JOIN villages v ON i.village_id = v.id
    $where
    ORDER BY i.created_at DESC
");
$stmt->execute($params);
$incidents = $stmt->fetchAll();
?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between mb-4">
        <h2 class="section-title">All Incident Reports</h2>
        <a href="../report.php" class="btn btn-danger">Report New Incident</a>
    </div>

    <div class="card card-stat p-4">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Tracking Code</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Ward</th>
                        <th>Village</th>
                        <th>Risk</th>
                        <th>Status</th>
                        <th>Date Reported</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($incidents as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['tracking_code']); ?></td>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td><?php echo htmlspecialchars($row['category_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['ward_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['village_name']); ?></td>
                            <td><?php echo risk_badge($row['risk_level']); ?></td>
                            <td><?php echo status_badge($row['status']); ?></td>
                            <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                            <td>
                                <a href="incident-view.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">
                                    View
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (count($incidents) === 0): ?>
                        <tr>
                            <td colspan="9" class="text-center">No incident reports found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>