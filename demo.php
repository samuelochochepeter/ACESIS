<?php include 'includes/header.php'; ?>

<section class="py-5">
    <div class="container">
        <h1 class="section-title mb-4">ACESIS Demo Guide</h1>

        <div class="card card-stat p-4 mb-4">
            <h4>Demo Scenario</h4>
            <p>
                A resident notices suspicious movement near a river bank at night and submits a report.
                The system calculates the risk score, notifies security users, places the incident on a map,
                and provides response recommendations.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card card-stat p-4 h-100">
                    <h5>Citizen Demo</h5>
                    <ol>
                        <li>Open Report Incident.</li>
                        <li>Submit a suspicious movement report.</li>
                        <li>Copy the tracking code.</li>
                        <li>Open Track Report and verify status.</li>
                    </ol>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-stat p-4 h-100">
                    <h5>Admin/Security Demo</h5>
                    <ol>
                        <li>Login as admin.</li>
                        <li>View notifications.</li>
                        <li>Open incident details.</li>
                        <li>Assign the case to a responder.</li>
                        <li>Update status to investigating or resolved.</li>
                        <li>View map, analytics, and risk prediction.</li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="alert alert-info mt-4">
            <strong>Default Admin:</strong> admin@acesis.local / password
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>