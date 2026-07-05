<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_login();

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: incidents.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'];
    $comment = clean_input($_POST['comment']);

    $stmt = $pdo->prepare("UPDATE incidents SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);

    if (!empty($comment)) {
        $commentStmt = $pdo->prepare("
            INSERT INTO incident_comments (incident_id, user_id, comment)
            VALUES (?, ?, ?)
        ");
        $commentStmt->execute([$id, $_SESSION['user_id'], $comment]);
    }

    log_action($pdo, $_SESSION['user_id'], "Updated incident status");
}

$stmt = $pdo->prepare("
    SELECT i.*, c.category_name, w.ward_name, v.village_name, u.full_name AS reporter_name
    FROM incidents i
    LEFT JOIN incident_categories c ON i.category_id = c.id
    LEFT JOIN wards w ON i.ward_id = w.id
    LEFT JOIN villages v ON i.village_id = v.id
    LEFT JOIN users u ON i.reporter_id = u.id
    WHERE i.id = ?
");
$stmt->execute([$id]);
$incident = $stmt->fetch();

if (!$incident) {
    header("Location: incidents.php");
    exit;
}

$commentsStmt = $pdo->prepare("
    SELECT ic.*, u.full_name
    FROM incident_comments ic
    LEFT JOIN users u ON ic.user_id = u.id
    WHERE ic.incident_id = ?
    ORDER BY ic.created_at DESC
");
$commentsStmt->execute([$id]);
$comments = $commentsStmt->fetchAll();

$evidenceStmt = $pdo->prepare("SELECT * FROM incident_evidence WHERE incident_id = ?");
$evidenceStmt->execute([$id]);
$evidence = $evidenceStmt->fetchAll();
?>

<?php include '../includes/header.php'; ?>

<div class="container py-4">
    <a href="incidents.php" class="btn btn-secondary mb-3">Back</a>

    <div class="card card-stat p-4 mb-4">
        <h2 class="section-title"><?php echo htmlspecialchars($incident['title']); ?></h2>

        <p><strong>Tracking Code:</strong> <?php echo htmlspecialchars($incident['tracking_code']); ?></p>
        <p><strong>Category:</strong> <?php echo htmlspecialchars($incident['category_name']); ?></p>
        <p><strong>Location:</strong> <?php echo htmlspecialchars($incident['ward_name'] . ' / ' . $incident['village_name']); ?></p>
        <p><strong>Risk Level:</strong> <?php echo risk_badge($incident['risk_level']); ?></p>
        <p><strong>AI Risk Score:</strong> <?php echo (int)$incident['risk_score']; ?> / 100</p>
        <p><strong>Status:</strong> <?php echo status_badge($incident['status']); ?></p>
        <p><strong>Reporter:</strong>
            <?php echo $incident['is_anonymous'] ? 'Anonymous' : htmlspecialchars($incident['reporter_name'] ?? 'Guest Reporter'); ?>
        </p>

        <hr>

        <h5>Description</h5>
        <p><?php echo nl2br(htmlspecialchars($incident['description'])); ?></p>
        <hr>
        <h5>Recommended Security Response</h5>
        <div class="alert alert-warning">
            <?php echo nl2br(htmlspecialchars($incident['recommendation'] ?? 'No recommendation available.')); ?>
        </div>

        <p><strong>Incident Date:</strong> <?php echo htmlspecialchars($incident['incident_date']); ?></p>
        <p><strong>Incident Time:</strong> <?php echo htmlspecialchars($incident['incident_time']); ?></p>
        <p><strong>Coordinates:</strong> <?php echo htmlspecialchars($incident['latitude'] . ', ' . $incident['longitude']); ?></p>
    </div>

    <div class="card card-stat p-4 mb-4">
        <h4>Update Incident Status</h4>

        <form method="POST">
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="pending" <?php if ($incident['status'] == 'pending') echo 'selected'; ?>>Pending</option>
                    <option value="verified" <?php if ($incident['status'] == 'verified') echo 'selected'; ?>>Verified</option>
                    <option value="investigating" <?php if ($incident['status'] == 'investigating') echo 'selected'; ?>>Investigating</option>
                    <option value="resolved" <?php if ($incident['status'] == 'resolved') echo 'selected'; ?>>Resolved</option>
                    <option value="false_alarm" <?php if ($incident['status'] == 'false_alarm') echo 'selected'; ?>>False Alarm</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Comment / Investigation Note</label>
                <textarea name="comment" class="form-control" rows="4"></textarea>
            </div>

            <button class="btn btn-primary">Update Status</button>
        </form>
    </div>

    <div class="card card-stat p-4 mb-4">
        <h4>Evidence</h4>

        <?php if (count($evidence) > 0): ?>
            <?php foreach ($evidence as $file): ?>
                <p>
                    <a href="../<?php echo htmlspecialchars($file['file_path']); ?>" target="_blank">
                        View <?php echo htmlspecialchars($file['file_type']); ?>
                    </a>
                </p>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No evidence uploaded.</p>
        <?php endif; ?>
    </div>

    <div class="card card-stat p-4">
        <h4>Investigation Comments</h4>

        <?php foreach ($comments as $comment): ?>
            <div class="border-bottom py-2">
                <strong><?php echo htmlspecialchars($comment['full_name'] ?? 'System User'); ?></strong>
                <small class="text-muted"><?php echo date('d M Y, h:i A', strtotime($comment['created_at'])); ?></small>
                <p><?php echo nl2br(htmlspecialchars($comment['comment'])); ?></p>
            </div>
        <?php endforeach; ?>

        <?php if (count($comments) === 0): ?>
            <p>No comments yet.</p>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>