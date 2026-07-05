<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_role(['admin']);

$logs = $pdo->query("
    SELECT a.*, u.full_name
    FROM audit_logs a
    LEFT JOIN users u ON a.user_id = u.id
    ORDER BY a.created_at DESC
")->fetchAll();

include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <h2 class="section-title mb-4">Audit Logs</h2>

    <div class="card card-stat p-4">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>User</th>
                    <th>Action</th>
                    <th>IP Address</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?= htmlspecialchars($log['full_name'] ?? 'System') ?></td>
                        <td><?= htmlspecialchars($log['action']) ?></td>
                        <td><?= htmlspecialchars($log['ip_address']) ?></td>
                        <td><?= date('d M Y, h:i A', strtotime($log['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>

                <?php if (count($logs) === 0): ?>
                    <tr>
                        <td colspan="4" class="text-center">No audit logs yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>