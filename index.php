<?php
require_once __DIR__.'/helpers/Security.php';
$app = require __DIR__.'/config/app.php';
Security::sessionStart();
$user = Security::user();
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="A secure digital platform for reporting crimes and tracking police investigations.">
    <title><?=Security::e($app['name'])?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top public-navbar">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <span class="brand-mark me-2"><i class="bi bi-shield-check"></i></span>
            <span class="d-none d-sm-inline">Crime Reporting</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="publicNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                <li class="nav-item"><a class="nav-link" href="#how-it-works">How It Works</a></li>
                <li class="nav-item"><a class="nav-link" href="#safety">Safety</a></li>
                <li class="nav-item ms-lg-3">
                    <?php if ($user): ?>
                        <a class="btn btn-light btn-sm px-3" href="<?=Security::e($user['role'])?>/dashboard.php"><i class="bi bi-grid me-1"></i>Dashboard</a>
                    <?php else: ?>
                        <a class="btn btn-outline-light btn-sm px-3 me-1" href="auth/login.php">Sign In</a>
                        <a class="btn btn-danger btn-sm px-3" href="auth/register.php">Register</a>
                    <?php endif; ?>
                </li>
            </ul>
        </div>
    </div>
</nav>

<header class="hero" id="home">
    <div class="hero-grid"></div>
    <div class="container position-relative">
        <div class="row align-items-center min-vh-hero">
            <div class="col-lg-7 py-5">
                <div class="hero-eyebrow"><i class="bi bi-lock-fill me-2"></i>Secure public reporting platform</div>
                <h1 class="hero-title">Every report can help<br><span>make a community safer.</span></h1>
                <p class="hero-lead">Document incidents, attach evidence, share accurate location details, and follow investigation progress through one trusted digital platform.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <?php if (!$user): ?>
                        <a href="auth/register.php" class="btn btn-danger btn-lg px-4"><i class="bi bi-file-earmark-plus me-2"></i>Report an Incident</a>
                        <a href="#how-it-works" class="btn btn-hero-secondary btn-lg px-4">See How It Works</a>
                    <?php else: ?>
                        <a href="citizen/report.php" class="btn btn-danger btn-lg px-4"><i class="bi bi-file-earmark-plus me-2"></i>Report an Incident</a>
                        <a href="<?=Security::e($user['role'])?>/dashboard.php" class="btn btn-hero-secondary btn-lg px-4">Open Dashboard</a>
                    <?php endif; ?>
                </div>
                <div class="hero-trust mt-4">
                    <span><i class="bi bi-shield-lock-fill"></i> Protected submission</span>
                    <span><i class="bi bi-clock-history"></i> Real-time tracking</span>
                    <span><i class="bi bi-person-check-fill"></i> Role-based access</span>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="hero-visual">
                    <div class="visual-ring ring-one"></div>
                    <div class="visual-ring ring-two"></div>
                    <div class="shield-card">
                        <i class="bi bi-shield-lock-fill"></i>
                        <strong>Safe. Secure. Traceable.</strong>
                        <small>Your report remains connected to a unique complaint reference.</small>
                    </div>
                    <div class="floating-status status-one"><i class="bi bi-check-circle-fill text-success"></i><span><b>Report Received</b><small>Verified &amp; recorded</small></span></div>
                    <div class="floating-status status-two"><i class="bi bi-search text-primary"></i><span><b>Under Investigation</b><small>Officer assigned</small></span></div>
                </div>
            </div>
        </div>
    </div>
</header>

<section class="quick-links">
    <div class="container">
        <div class="row g-0 quick-grid">
            <div class="col-md-4"><a href="auth/register.php"><i class="bi bi-file-earmark-medical"></i><span><b>Submit a Complaint</b><small>Provide incident details and evidence</small></span><i class="bi bi-arrow-right ms-auto"></i></a></div>
            <div class="col-md-4"><a href="citizen/complaints.php"><i class="bi bi-search"></i><span><b>Track Your Complaint</b><small>Check status and investigation updates</small></span><i class="bi bi-arrow-right ms-auto"></i></a></div>
            <div class="col-md-4"><a href="auth/login.php"><i class="bi bi-person-badge"></i><span><b>Official Portal</b><small>Secure access for police and administrators</small></span><i class="bi bi-arrow-right ms-auto"></i></a></div>
        </div>
    </div>
</section>

<main>
    <section class="section-space" id="features">
        <div class="container">
            <div class="section-heading text-center">
                <span class="section-kicker">One platform, complete case visibility</span>
                <h2>Powerful features for every participant</h2>
                <p>Designed to simplify crime reporting while protecting information and supporting efficient investigations.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4"><article class="feature-card"><div class="feature-icon"><i class="bi bi-fingerprint"></i></div><h3>Secure Identity</h3><p>Role-based accounts, hashed passwords, protected sessions and CSRF safeguards keep access authorized.</p><ul><li>Citizen, officer and administrator roles</li><li>Secure login and password recovery</li><li>Session inactivity protection</li></ul></article></div>
                <div class="col-md-6 col-lg-4"><article class="feature-card"><div class="feature-icon"><i class="bi bi-cloud-arrow-up"></i></div><h3>Evidence Management</h3><p>Attach relevant documents and media while preserving original filenames and upload metadata.</p><ul><li>Images, video and PDF evidence</li><li>10 MB file-size validation</li><li>Allowed-type and MIME verification</li></ul></article></div>
                <div class="col-md-6 col-lg-4"><article class="feature-card"><div class="feature-icon"><i class="bi bi-geo-alt-fill"></i></div><h3>Precise Incident Location</h3><p>Capture addresses and optional map coordinates to give investigators an accurate incident context.</p><ul><li>Street address and landmark details</li><li>Latitude and longitude fields</li><li>Police station association</li></ul></article></div>
                <div class="col-md-6 col-lg-4"><article class="feature-card"><div class="feature-icon"><i class="bi bi-diagram-3"></i></div><h3>Investigation Workflow</h3><p>Move complaints through clear investigation stages with a complete timeline for every change.</p><ul><li>Pending and in-investigation stages</li><li>Resolved, closed or rejected outcomes</li><li>Officer notes and remarks</li></ul></article></div>
                <div class="col-md-6 col-lg-4"><article class="feature-card"><div class="feature-icon"><i class="bi bi-bell"></i></div><h3>Notifications &amp; Tracking</h3><p>Receive important status updates and use the complaint reference to track progress at any time.</p><ul><li>Complaint-specific notifications</li><li>Status history and timestamps</li><li>Printable report summaries</li></ul></article></div>
                <div class="col-md-6 col-lg-4"><article class="feature-card"><div class="feature-icon"><i class="bi bi-bar-chart-line"></i></div><h3>Analytics Dashboard</h3><p>Monitor case volume, category trends and workload with concise charts and operational summaries.</p><ul><li>Total, pending and resolved counts</li><li>Crime category analysis</li><li>Recent complaint overview</li></ul></article></div>
            </div>
        </div>
    </section>

    <section class="section-space workflow-section" id="how-it-works">
        <div class="container">
            <div class="section-heading text-center">
                <span class="section-kicker">Simple and transparent</span>
                <h2>How a crime report moves through the system</h2>
            </div>
            <div class="workflow-line"></div>
            <div class="row g-4">
                <div class="col-md-3"><div class="workflow-card"><span>01</span><i class="bi bi-person-plus"></i><h3>Register</h3><p>Create a citizen account using a valid email and secure password.</p></div></div>
                <div class="col-md-3"><div class="workflow-card"><span>02</span><i class="bi bi-file-earmark-text"></i><h3>Report</h3><p>Describe the incident and attach available evidence or location details.</p></div></div>
                <div class="col-md-3"><div class="workflow-card"><span>03</span><i class="bi bi-person-workspace"></i><h3>Investigate</h3><p>An administrator assigns the case and an authorized officer investigates.</p></div></div>
                <div class="col-md-3"><div class="workflow-card"><span>04</span><i class="bi bi-check2-circle"></i><h3>Track &amp; Resolve</h3><p>Follow status changes until the case is resolved, closed or rejected.</p></div></div>
            </div>
        </div>
    </section>

    <section class="section-space role-section">
        <div class="container">
            <div class="section-heading text-center">
                <span class="section-kicker">Purpose-built workspaces</span>
                <h2>Tools tailored to every role</h2>
            </div>
            <div class="row g-4">
                <div class="col-lg-4"><div class="role-card citizen-role"><i class="bi bi-person-circle"></i><h3>Citizens</h3><p>Submit and manage complaints from one personal portal.</p><ul><li>Complaint history</li><li>Status tracking</li><li>Secure evidence uploads</li><li>Unique reference IDs</li></ul></div></div>
                <div class="col-lg-4"><div class="role-card officer-role"><i class="bi bi-person-workspace"></i><h3>Police Officers</h3><p>Handle assigned investigations and document progress.</p><ul><li>Assigned-case inbox</li><li>Investigation notes</li><li>Status updates</li><li>Printable reports</li></ul></div></div>
                <div class="col-lg-4"><div class="role-card admin-role"><i class="bi bi-shield-check"></i><h3>Administrators</h3><p>Coordinate resources and maintain system-wide visibility.</p><ul><li>User and station management</li><li>Case assignments</li><li>Analytics and reports</li><li>Audit trail monitoring</li></ul></div></div>
            </div>
        </div>
    </section>

    <section class="safety-section" id="safety">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="section-kicker text-light">Security &amp; responsible use</span>
                    <h2 class="text-white mt-2">Built around privacy and accountability</h2>
                    <p class="text-white-50">The platform reduces duplicate information, records administrative activity, and ensures users only see content authorized for their role.</p>
                    <div class="safety-grid">
                        <div><i class="bi bi-lock-fill"></i><span><b>Prepared Statements</b><small>Database access uses parameterized PDO queries.</small></span></div>
                        <div><i class="bi bi-key-fill"></i><span><b>Password Protection</b><small>Bcrypt password hashing protects credentials.</small></span></div>
                        <div><i class="bi bi-shield-fill-check"></i><span><b>XSS &amp; CSRF Safeguards</b><small>Output escaping and request tokens protect actions.</small></span></div>
                        <div><i class="bi bi-journal-check"></i><span><b>Audit Trails</b><small>Important administrative actions are recorded.</small></span></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="emergency-card">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <div><h3>In immediate danger?</h3><p>Do not wait for an online report if a crime is in progress or someone needs urgent assistance. Contact local emergency services now.</p></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <div class="cta-card">
                <div><span>Need to report an incident?</span><h2>Make your report clear, secure and traceable.</h2></div>
                <?php if (!$user): ?>
                    <a href="auth/register.php" class="btn btn-light btn-lg px-4">Create Citizen Account <i class="bi bi-arrow-right ms-2"></i></a>
                <?php else: ?>
                    <a href="citizen/report.php" class="btn btn-light btn-lg px-4">Submit a Report <i class="bi bi-arrow-right ms-2"></i></a>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<footer class="public-footer">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-5"><h5><i class="bi bi-shield-check me-2"></i>Crime Reporting &amp; Management System</h5><p>A secure digital bridge between citizens and authorized law enforcement teams.</p></div>
            <div class="col-6 col-lg-2"><h6>Platform</h6><a href="#features">Features</a><a href="#how-it-works">How It Works</a><a href="#safety">Security</a></div>
            <div class="col-6 col-lg-2"><h6>Accounts</h6><a href="auth/login.php">Sign In</a><a href="auth/register.php">Register</a></div>
            <div class="col-lg-3"><h6>System Status</h6><span class="status-online"><i class="bi bi-circle-fill"></i> Online and accepting reports</span></div>
        </div>
        <hr>
        <div class="footer-bottom"><span>&copy; <?=date('Y')?> Crime Reporting &amp; Management System</span><span>Authorized use only</span></div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
