<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_login();

$user_id = $_SESSION['user_id'];

if (isset($_GET['read'])) {
    $notification_id = (int)$_GET['read'];

    $stmt = $pdo->prepare("
        UPDATE notifications
        SET is_read = 1
        WHERE id = ?
        AND user_id = ?
    ");
    $stmt->execute([$notification_id, $user_id]);
}

$stmt = $pdo->prepare("
    SELECT n.*, i.tracking_code
    FROM notifications n
    LEFT JOIN incidents i ON n.incident_id = i.id
    WHERE n.user_id = ?
    ORDER BY n.created_at DESC
");
$stmt->execute([$user_id]);
$notifications = $stmt->fetchAll();
?>

<?php include '../includes/header.php'; ?>

<div class="container py-4">
    <h2 class="section-title mb-4">Notifications</h2>

    <div class="card card-stat p-4">
        <?php if (count($notifications) > 0): ?>
            <?php foreach ($notifications as $notification): ?>
                <div class="border-bottom py-3 <?php echo $notification['is_read'] ? '' : 'bg-light'; ?>">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5><?php echo htmlspecialchars($notification['title']); ?></h5>
                            <p class="mb-1"><?php echo htmlspecialchars($notification['message']); ?></p>

                            <?php if ($notification['incident_id']): ?>
                                <a href="incident-view.php?id=<?php echo $notification['incident_id']; ?>" class="btn btn-sm btn-primary mt-2">
                                    View Incident
                                </a>
                            <?php endif; ?>

                            <?php if (!$notification['is_read']): ?>
                                <a href="notifications.php?read=<?php echo $notification['id']; ?>" class="btn btn-sm btn-outline-success mt-2">
                                    Mark as Read
                                </a>
                            <?php endif; ?>
                        </div>

                        <small class="text-muted">
                            <?php echo date('d M Y, h:i A', strtotime($notification['created_at'])); ?>
                        </small>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No notifications yet.</p>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>