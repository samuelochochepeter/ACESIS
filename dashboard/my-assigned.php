<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_role(['admin','security_agency','vigilante']);

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT i.*, c.category_name, w.ward_name, v.village_name
    FROM incidents i
    LEFT JOIN incident_categories c ON i.category_id = c.id
    LEFT JOIN wards w ON i.ward_id = w.id
    LEFT JOIN villages v ON i.village_id = v.id
    WHERE i.assigned_to = ?
    ORDER BY i.created_at DESC
");
$stmt->execute([$user_id]);
$incidents = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <h2 class="section-title mb-4">My Assigned Incidents</h2>

    <div class="card card-stat p-4">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Tracking Code</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Location</th>
                    <th>Risk</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($incidents as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['tracking_code']) ?></td>
                        <td><?= htmlspecialchars($row['title']) ?></td>
                        <td><?= htmlspecialchars($row['category_name']) ?></td>
                        <td><?= htmlspecialchars($row['ward_name'] . ' / ' . $row['village_name']) ?></td>
                        <td><?= risk_badge($row['risk_level']) ?></td>
                        <td><?= status_badge($row['status']) ?></td>
                        <td>
                            <a href="incident-view.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">View</a>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (count($incidents) === 0): ?>
                    <tr>
                        <td colspan="7" class="text-center">No assigned incidents yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>