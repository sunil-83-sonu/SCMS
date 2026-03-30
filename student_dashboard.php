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
$recentAttendance = fetch_student_attendance_rows($conn, (int) $student["id"], 8);
$flash = consume_flash();

$courseMatesStatement = $conn->prepare(
    "SELECT COUNT(*) AS total FROM students WHERE course = ?"
);
$courseMatesStatement->bind_param("s", $student["course"]);
$courseMatesStatement->execute();
$courseMates = (int) ($courseMatesStatement->get_result()->fetch_assoc()["total"] ?? 0);

$notices = dashboard_notices();
$attendanceHealthy = $summary["percentage"] >= 75;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | <?php echo h(app_name()); ?></title>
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
                <a class="active" href="student_dashboard.php">Overview</a>
                <a href="student_profile.php">My Profile</a>
                <a href="library.php">Library</a>
                <a href="sports.php">Sports</a>
            </nav>

            <div class="sidebar-footer">
                <p class="muted-text"><?php echo h($student["course"]); ?> | <?php echo h($student["year"]); ?></p>
                <a class="ghost-link" href="auth/logout.php">Logout</a>
            </div>
        </aside>

        <main class="dashboard-main">
            <header class="topbar">
                <div class="topbar-copy">
                    <p class="eyebrow">Student workspace</p>
                    <h1>Welcome, <?php echo h($student["name"]); ?></h1>
                    <p class="muted-text">Track your attendance and account status from one place.</p>
                </div>
                <div class="topbar-side">
                    <div class="meta-chips">
                        <span class="meta-chip"><?php echo h($student["course"]); ?></span>
                        <span class="meta-chip"><?php echo h($student["status"]); ?></span>
                    </div>
                    <a class="primary-button compact" href="student_profile.php">View profile</a>
                </div>
            </header>

            <?php if ($flash): ?>
                <div class="alert <?php echo h($flash["type"]); ?>">
                    <?php echo h($flash["message"]); ?>
                </div>
            <?php endif; ?>

            <section class="stat-grid">
                <article class="stat-card">
                    <span>Course</span>
                    <strong><?php echo h($student["course"]); ?></strong>
                    <small>Current enrolled programme</small>
                </article>
                <article class="stat-card">
                    <span>Batch year</span>
                    <strong><?php echo h($student["year"]); ?></strong>
                    <small>Admission year</small>
                </article>
                <article class="stat-card">
                    <span>Attendance</span>
                    <strong><?php echo h($summary["percentage"]); ?>%</strong>
                    <small><?php echo h($summary["present"]); ?> present out of <?php echo h($summary["total"]); ?></small>
                </article>
                <article class="stat-card">
                    <span>Course peers</span>
                    <strong><?php echo h($courseMates); ?></strong>
                    <small>Students in your course</small>
                </article>
            </section>

            <section class="panel-grid">
                <article class="panel">
                    <div class="panel-header">
                        <div>
                            <p class="eyebrow">Attendance status</p>
                            <h2>Current standing</h2>
                        </div>
                    </div>

                    <div class="progress-panel">
                        <div
                            class="progress-ring <?php echo $attendanceHealthy ? "good" : "warning"; ?>"
                            style="--progress-angle: <?php echo h((string) round($summary["percentage"] * 3.6, 1)); ?>deg;"
                        >
                            <span><?php echo h($summary["percentage"]); ?>%</span>
                        </div>
                        <div class="progress-copy">
                            <p>
                                <?php if ($attendanceHealthy): ?>
                                    Your attendance is in a healthy range.
                                <?php else: ?>
                                    Your attendance is below the recommended 75% threshold.
                                <?php endif; ?>
                            </p>
                            <div class="metric-list">
                                <div class="metric-row">
                                    <span>Present classes</span>
                                    <strong><?php echo h($summary["present"]); ?></strong>
                                </div>
                                <div class="metric-row">
                                    <span>Absent classes</span>
                                    <strong><?php echo h($summary["absent"]); ?></strong>
                                </div>
                                <div class="metric-row">
                                    <span>Total classes</span>
                                    <strong><?php echo h($summary["total"]); ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>

                <article class="panel">
                    <div class="panel-header">
                        <div>
                            <p class="eyebrow">Resources</p>
                            <h2>Campus links</h2>
                        </div>
                    </div>

                    <div class="action-grid">
                        <a class="action-card" href="student_profile.php">
                            <strong>Profile</strong>
                            <span>Review your registered course, year, and status.</span>
                        </a>
                        <a class="action-card" href="auth/forgot_password.php">
                            <strong>Password reset</strong>
                            <span>Reset your account password securely.</span>
                        </a>
                        <a class="action-card" href="library.php">
                            <strong>Library access</strong>
                            <span>Browse available learning resources and books.</span>
                        </a>
                    </div>
                </article>
            </section>

            <section class="panel-grid">
                <article class="panel">
                    <div class="panel-header">
                        <div>
                            <p class="eyebrow">Attendance history</p>
                            <h2>Latest records</h2>
                        </div>
                    </div>

                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($recentAttendance): ?>
                                    <?php foreach ($recentAttendance as $entry): ?>
                                        <tr>
                                            <td><?php echo h(format_display_date($entry["date"])); ?></td>
                                            <td>
                                                <span class="status-pill <?php echo $entry["status"] === "Present" ? "success" : "danger"; ?>">
                                                    <?php echo h($entry["status"]); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="2">No attendance has been marked for your account yet.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </article>

                <article class="panel">
                    <div class="panel-header">
                        <div>
                            <p class="eyebrow">Updates</p>
                            <h2>College notices</h2>
                        </div>
                    </div>

                    <div class="notice-list compact">
                        <?php foreach ($notices as $notice): ?>
                            <article class="notice-item">
                                <div>
                                    <h3><?php echo h($notice["title"]); ?></h3>
                                    <p><?php echo h(format_display_date($notice["date"])); ?></p>
                                </div>
                                <span class="status-pill info"><?php echo h($notice["status"]); ?></span>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </article>
            </section>
        </main>
    </div>
</body>
</html>
