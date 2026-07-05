<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_login();
?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid py-4">
    <h2 class="section-title mb-4">Security Analytics Dashboard</h2>

    <div class="row g-4 mb-4" id="summaryCards">
        <div class="col-md-3">
            <div class="card card-stat p-4">
                <h6>Total Reports</h6>
                <h2 id="totalReports">0</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-stat p-4">
                <h6>Pending</h6>
                <h2 id="pendingReports" class="text-warning">0</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-stat p-4">
                <h6>Critical Alerts</h6>
                <h2 id="criticalReports" class="text-danger">0</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-stat p-4">
                <h6>Resolved Cases</h6>
                <h2 id="resolvedReports" class="text-success">0</h2>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card card-stat p-4">
                <h5>Reports by Category</h5>
                <canvas id="categoryChart"></canvas>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card card-stat p-4">
                <h5>Reports by Risk Level</h5>
                <canvas id="riskChart"></canvas>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card card-stat p-4">
                <h5>Reports by Status</h5>
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card card-stat p-4">
                <h5>Reports by Ward</h5>
                <canvas id="wardChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="../assets/js/dashboard-charts.js"></script>

<?php include '../includes/footer.php'; ?>