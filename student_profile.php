<?php

require_once __DIR__ . "/includes/app.php";

$sessionStudent = require_student();
$student = fetch_student_by_id($conn, (int) $sessionStudent["id"]);

if (!$student) {
    unset($_SESSION["student"]);
    set_flash("error", "Your student profile could not be loaded.");
    redirect("auth/login.php");
}

store_student_session($student);
$summary = fetch_student_attendance_summary($conn, (int) $student["id"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | <?php echo h(app_name()); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="dashboard-page">
    <div class="dashboard-shell">
        <aside class="dashboard-sidebar student-sidebar">
            <div>
                <a class="brand-mark" href="index.php"><?php echo h(app_name()); ?></a>
                <p class="sidebar-title">Student portal</p>
            </div>

            <nav class="dashboard-nav">
                <a href="student_dashboard.php">Overview</a>
                <a class="active" href="student_profile.php">My Profile</a>
                <a href="library.php">Library</a>
                <a href="sports.php">Sports</a>
            </nav>

            <div class="sidebar-footer">
                <p class="muted-text"><?php echo h($student["email"]); ?></p>
                <a class="ghost-link" href="auth/logout.php">Logout</a>
            </div>
        </aside>

        <main class="dashboard-main">
            <header class="topbar">
                <div class="topbar-copy">
                    <p class="eyebrow">Student profile</p>
                    <h1><?php echo h($student["name"]); ?></h1>
                    <p class="muted-text">Registered account details and attendance summary.</p>
                </div>
                <div class="topbar-side">
                    <div class="meta-chips">
                        <span class="meta-chip"><?php echo h($student["course"]); ?></span>
                        <span class="meta-chip"><?php echo h($summary["percentage"]); ?>% attendance</span>
                    </div>
                    <a class="primary-button compact" href="student_dashboard.php">Back to dashboard</a>
                </div>
            </header>

            <section class="panel-grid">
                <article class="panel">
                    <div class="panel-header">
                        <div>
                            <p class="eyebrow">Account information</p>
                            <h2>Profile details</h2>
                        </div>
                    </div>

                    <div class="detail-grid">
                        <div class="detail-card">
                            <span>Student ID</span>
                            <strong>#<?php echo h($student["id"]); ?></strong>
                        </div>
                        <div class="detail-card">
                            <span>Email address</span>
                            <strong><?php echo h($student["email"]); ?></strong>
                        </div>
                        <div class="detail-card">
                            <span>Course</span>
                            <strong><?php echo h($student["course"]); ?></strong>
                        </div>
                        <div class="detail-card">
                            <span>Admission year</span>
                            <strong><?php echo h($student["year"]); ?></strong>
                        </div>
                        <div class="detail-card">
                            <span>Account status</span>
                            <strong><?php echo h($student["status"]); ?></strong>
                        </div>
                        <div class="detail-card">
                            <span>Password help</span>
                            <strong><a class="text-link" href="auth/forgot_password.php">Reset password</a></strong>
                        </div>
                    </div>
                </article>

                <article class="panel">
                    <div class="panel-header">
                        <div>
                            <p class="eyebrow">Attendance summary</p>
                            <h2>Performance snapshot</h2>
                        </div>
                    </div>

                    <div class="metric-list">
                        <div class="metric-row">
                            <span>Total classes</span>
                            <strong><?php echo h($summary["total"]); ?></strong>
                        </div>
                        <div class="metric-row">
                            <span>Present</span>
                            <strong><?php echo h($summary["present"]); ?></strong>
                        </div>
                        <div class="metric-row">
                            <span>Absent</span>
                            <strong><?php echo h($summary["absent"]); ?></strong>
                        </div>
                        <div class="metric-row">
                            <span>Attendance percentage</span>
                            <strong><?php echo h($summary["percentage"]); ?>%</strong>
                        </div>
                    </div>
                </article>
            </section>
        </main>
    </div>
</body>
</html>
