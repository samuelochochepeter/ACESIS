<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$result = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tracking_code = clean_input($_POST['tracking_code']);

    $stmt = $pdo->prepare("
        SELECT i.*, c.category_name, w.ward_name, v.village_name
        FROM incidents i
        LEFT JOIN incident_categories c ON i.category_id = c.id
        LEFT JOIN wards w ON i.ward_id = w.id
        LEFT JOIN villages v ON i.village_id = v.id
        WHERE i.tracking_code = ?
    ");
    $stmt->execute([$tracking_code]);
    $result = $stmt->fetch();

    if (!$result) {
        $error = "No incident found with that tracking code.";
    }
}
?>

<?php include 'includes/header.php'; ?>

<section class="py-5">
    <div class="container">
        <div class="col-lg-7 mx-auto">
            <div class="card card-stat p-4">
                <h3 class="section-title mb-3">Track Incident Report</h3>
                <p class="text-muted">
                    Enter your tracking code to check the current status of your submitted incident.
                </p>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" class="mb-4">
                    <div class="mb-3">
                        <label>Tracking Code</label>
                        <input type="text" name="tracking_code" class="form-control" placeholder="Example: ACESIS-20260701-ABC123" required>
                    </div>

                    <button class="btn btn-primary w-100">Track Report</button>
                </form>

                <?php if ($result): ?>
                    <hr>

                    <h4>Incident Status</h4>

                    <p><strong>Tracking Code:</strong> <?php echo htmlspecialchars($result['tracking_code']); ?></p>
                    <p><strong>Title:</strong> <?php echo htmlspecialchars($result['title']); ?></p>
                    <p><strong>Category:</strong> <?php echo htmlspecialchars($result['category_name']); ?></p>
                    <p><strong>Location:</strong> <?php echo htmlspecialchars($result['ward_name'] . ' / ' . $result['village_name']); ?></p>
                    <p><strong>Risk Level:</strong> <?php echo risk_badge($result['risk_level']); ?></p>
                    <p><strong>Risk Score:</strong> <?php echo (int)$result['risk_score']; ?> / 100</p>
                    <div class="alert alert-warning">
                    <strong>Security Advisory:</strong><br>
                    <?php echo nl2br(htmlspecialchars($result['recommendation'] ?? 'Your report is being reviewed.')); ?>
                </div>
                    <p><strong>Status:</strong> <?php echo status_badge($result['status']); ?></p>
                    <p><strong>Date Reported:</strong> <?php echo date('d M Y, h:i A', strtotime($result['created_at'])); ?></p>

                    <div class="alert alert-info">
                        Your report is being reviewed by authorized security personnel. Keep your tracking code safe.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>