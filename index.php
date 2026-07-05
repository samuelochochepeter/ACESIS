<?php include 'includes/header.php'; ?>

<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge bg-danger px-3 py-2 mb-3">
                    Community Security Intelligence Platform
                </span>

                <h1>Agatu Community Early Warning & Security Intelligence System</h1>

                <p class="lead mt-3">
                    ACESIS helps residents, community leaders, and security responders detect early warning signs,
                    report suspicious activity, monitor risk hotspots, and improve response coordination across Agatu LGA.
                </p>

                <div class="mt-4">
                    <a href="report.php" class="btn btn-danger btn-lg me-2">Report Incident</a>
                    <a href="track.php" class="btn btn-outline-light btn-lg me-2">Track Report</a>
                    <a href="login.php" class="btn btn-primary btn-lg">Login</a>
                </div>

                <div class="row mt-5 g-3">
                    <div class="col-4">
                        <h3 class="fw-bold text-info">24/7</h3>
                        <small>Reporting Access</small>
                    </div>

                    <div class="col-4">
                        <h3 class="fw-bold text-warning">AI</h3>
                        <small>Risk Scoring</small>
                    </div>

                    <div class="col-4">
                        <h3 class="fw-bold text-success">SOC</h3>
                        <small>Monitoring View</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 mt-5 mt-lg-0">
                <div class="cyber-card p-4">
                    <h4 class="fw-bold text-danger">Emergency Intelligence Focus</h4>
                    <p class="text-muted">
                        The platform converts community reports into actionable intelligence for faster decision-making.
                    </p>

                    <div class="alert-strip mb-3">
                        <strong>High Priority Reports:</strong><br>
                        Gunshots, Kidnapping, Armed Movement, Illegal Arms, Road Blocks.
                    </div>

                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">✅ Anonymous Incident Reporting</li>
                        <li class="mb-2">✅ Interactive Risk Map</li>
                        <li class="mb-2">✅ Threat Prediction Dashboard</li>
                        <li class="mb-2">✅ Notification and Tracking System</li>
                        <li class="mb-2">✅ Security Agency Workflow</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center mb-2">How ACESIS Works</h2>
        <p class="section-subtitle text-center mb-5">
            ACESIS follows a simple intelligence cycle: report, verify, analyze, and respond.
        </p>

        <div class="row g-4">
            <div class="col-md-3">
                <div class="card card-stat h-100 text-center p-4">
                    <div class="stat-icon icon-danger mx-auto">!</div>
                    <h5>Report</h5>
                    <p>Community members submit suspicious activities with location and evidence.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-stat h-100 text-center p-4">
                    <div class="stat-icon icon-warning mx-auto">✓</div>
                    <h5>Verify</h5>
                    <p>Authorized security users review, verify, and classify submitted reports.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-stat h-100 text-center p-4">
                    <div class="stat-icon icon-primary mx-auto">📍</div>
                    <h5>Monitor</h5>
                    <p>Incidents appear on maps, dashboards, analytics, and risk prediction panels.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-stat h-100 text-center p-4">
                    <div class="stat-icon icon-success mx-auto">↗</div>
                    <h5>Respond</h5>
                    <p>Security officers and responders take action based on verified intelligence.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="security-panel">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h2 class="fw-bold">Built for Local Security Challenges</h2>
                    <p class="mt-3">
                        In many communities, danger signs are noticed early but reported late.
                        ACESIS reduces communication delay by allowing residents to report threats
                        directly into a structured monitoring system.
                    </p>
                </div>

                <div class="col-lg-5">
                    <ul class="mb-0">
                        <li>Suspicious Movement Tracking</li>
                        <li>Incident Status Updates</li>
                        <li>Ward Hotspot Ranking</li>
                        <li>Threat-Level Prediction</li>
                        <li>Evidence and Case Management</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>