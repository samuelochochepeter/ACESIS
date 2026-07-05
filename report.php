<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

session_start();

$success = '';
$error = '';

$categories = $pdo->query("SELECT * FROM incident_categories ORDER BY category_name")->fetchAll();
$wards = $pdo->query("SELECT * FROM wards ORDER BY ward_name")->fetchAll();
$villages = $pdo->query("SELECT * FROM villages ORDER BY village_name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tracking_code = generate_tracking_code();
    $reporter_id = $_SESSION['user_id'] ?? null;
    $category_id = $_POST['category_id'];
    $ward_id = $_POST['ward_id'];
    $village_id = $_POST['village_id'];
    $title = clean_input($_POST['title']);
    $description = clean_input($_POST['description']);
    $incident_date = $_POST['incident_date'];
    $incident_time = $_POST['incident_time'];
    $latitude = $_POST['latitude'] ?: null;
    $longitude = $_POST['longitude'] ?: null;
    $is_anonymous = isset($_POST['is_anonymous']) ? 1 : 0;

$riskStmt = $pdo->prepare("SELECT default_risk, category_name FROM incident_categories WHERE id = ?");
$riskStmt->execute([$category_id]);
$risk = $riskStmt->fetch();

$default_risk = $risk ? $risk['default_risk'] : 'medium';
$category_name = $risk ? $risk['category_name'] : 'General Report';

$wardCountStmt = $pdo->prepare("
    SELECT COUNT(*) FROM incidents 
    WHERE ward_id = ? 
    AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
");
$wardCountStmt->execute([$ward_id]);
$ward_report_count = $wardCountStmt->fetchColumn();

$risk_score = calculate_risk_score($default_risk, $incident_time, $ward_report_count);
$risk_level = risk_level_from_score($risk_score);
$recommendation = generate_security_recommendation($category_name, $risk_level);


    $stmt = $pdo->prepare("
    INSERT INTO incidents (
        tracking_code, reporter_id, category_id, ward_id, village_id,
        title, description, incident_date, incident_time,
        latitude, longitude, risk_level, risk_score, recommendation, is_anonymous
    )
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->execute([
    $tracking_code, $reporter_id, $category_id, $ward_id, $village_id,
    $title, $description, $incident_date, $incident_time,
    $latitude, $longitude, $risk_level, $risk_score, $recommendation, $is_anonymous
]);

    $incident_id = $pdo->lastInsertId();

    $notifyTitle = "New Incident Reported";
    $notifyMessage = "A new incident has been reported with tracking code: " . $tracking_code;

    notify_admins_and_security($pdo, $incident_id, $notifyTitle, $notifyMessage);

    if (!empty($_FILES['evidence']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'mp4', 'mp3', 'wav', 'pdf'];
        $fileName = $_FILES['evidence']['name'];
        $tmpName = $_FILES['evidence']['tmp_name'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $newName = time() . '_' . uniqid() . '.' . $ext;
            $path = 'uploads/incident_photos/' . $newName;

            move_uploaded_file($tmpName, $path);

            $type = in_array($ext, ['jpg','jpeg','png']) ? 'photo' :
                (in_array($ext, ['mp4']) ? 'video' :
                (in_array($ext, ['mp3','wav']) ? 'audio' : 'document'));

            $ev = $pdo->prepare("
                INSERT INTO incident_evidence (incident_id, file_type, file_path)
                VALUES (?, ?, ?)
            ");
            $ev->execute([$incident_id, $type, $path]);
        }
    }

    $success = "Incident submitted successfully. Tracking Code: " . $tracking_code;
}
?>

<?php include 'includes/header.php'; ?>

<section class="py-5">
    <div class="container">
        <div class="col-lg-8 mx-auto">
            <div class="card card-stat p-4">
                <h3 class="section-title mb-3">Report Security Incident</h3>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label>Incident Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label>Category</label>
                            <select name="category_id" class="form-control" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>">
                                        <?php echo htmlspecialchars($cat['category_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Ward</label>
                            <select name="ward_id" class="form-control">
                                <option value="">Select Ward</option>
                                <?php foreach ($wards as $ward): ?>
                                    <option value="<?php echo $ward['id']; ?>">
                                        <?php echo htmlspecialchars($ward['ward_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Village</label>
                            <select name="village_id" class="form-control">
                                <option value="">Select Village</option>
                                <?php foreach ($villages as $village): ?>
                                    <option value="<?php echo $village['id']; ?>">
                                        <?php echo htmlspecialchars($village['village_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="5" required></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Date</label>
                            <input type="date" name="incident_date" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Time</label>
                            <input type="time" name="incident_time" class="form-control">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Latitude</label>
                            <input type="text" name="latitude" class="form-control" placeholder="Optional">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Longitude</label>
                            <input type="text" name="longitude" class="form-control" placeholder="Optional">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Upload Evidence</label>
                        <input type="file" name="evidence" class="form-control">
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" name="is_anonymous" class="form-check-input" id="anonymous">
                        <label for="anonymous" class="form-check-label">Submit anonymously</label>
                    </div>

                    <button class="btn btn-danger w-100">Submit Incident</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>