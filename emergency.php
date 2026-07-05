<?php
require_once 'config/database.php';
include 'includes/header.php';

$stmt = $pdo->query("SELECT * FROM emergency_contacts ORDER BY contact_type, contact_name");
$contacts = $stmt->fetchAll();
?>

<section class="py-5">
    <div class="container">
        <h1 class="section-title mb-4">Emergency Contacts</h1>

        <div class="row g-4">
            <?php foreach ($contacts as $contact): ?>
                <div class="col-md-6">
                    <div class="card card-stat p-4 h-100">
                        <h5><?php echo htmlspecialchars($contact['contact_name']); ?></h5>
                        <p class="mb-1"><strong>Organization:</strong> <?php echo htmlspecialchars($contact['organization']); ?></p>
                        <p class="mb-1"><strong>Phone:</strong> <?php echo htmlspecialchars($contact['phone']); ?></p>
                        <p class="mb-1"><strong>Location:</strong> <?php echo htmlspecialchars($contact['location']); ?></p>
                        <span class="badge bg-primary"><?php echo htmlspecialchars($contact['contact_type']); ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>