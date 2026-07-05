<?php include 'includes/header.php'; ?>

<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center mb-4">Choose Registration Type</h2>

        <div class="row g-4">
            <div class="col-md-3">
                <div class="card card-stat p-4 text-center h-100">
                    <h4>Citizen</h4>
                    <p>For general community members.</p>
                    <a href="register-citizen.php" class="btn btn-primary">Register</a>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-stat p-4 text-center h-100">
                    <h4>Security Agency</h4>
                    <p>For police, NSCDC, DSS, etc.</p>
                    <a href="register-security.php" class="btn btn-danger">Register</a>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-stat p-4 text-center h-100">
                    <h4>Vigilante</h4>
                    <p>For local security volunteers.</p>
                    <a href="register-vigilante.php" class="btn btn-success">Register</a>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-stat p-4 text-center h-100">
                    <h4>Village Chief</h4>
                    <p>For traditional/community leaders.</p>
                    <a href="register-chief.php" class="btn btn-dark">Register</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>