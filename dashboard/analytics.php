<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_role(['admin','security_agency','village_chief']);

include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <h2 class="section-title mb-4">Security Analytics</h2>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card card-stat p-4">
                <h5>Reports by Category</h5>
                <canvas id="categoryChart"></canvas>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-stat p-4">
                <h5>Reports by Risk Level</h5>
                <canvas id="riskChart"></canvas>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-stat p-4">
                <h5>Reports by Status</h5>
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-stat p-4">
                <h5>Reports by Ward</h5>
                <canvas id="wardChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="/ACESIS/assets/js/dashboard-charts.js"></script>

<?php include '../includes/footer.php'; ?>