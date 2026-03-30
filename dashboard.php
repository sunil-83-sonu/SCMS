<?php

require_once __DIR__ . "/includes/app.php";

$admin = require_admin();
$flash = consume_flash();

$totalStudents = (int) ($conn->query("SELECT COUNT(*) AS total FROM students")->fetch_assoc()["total"] ?? 0);
$totalCourses = (int) ($conn->query("SELECT COUNT(DISTINCT course) AS total FROM students")->fetch_assoc()["total"] ?? 0);
$attendanceToday = (int) ($conn->query("SELECT COUNT(*) AS total FROM attendance WHERE date = CURDATE()")->fetch_assoc()["total"] ?? 0);
$attendanceTotals = $conn->query(
    "SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) AS present
     FROM attendance"
)->fetch_assoc() ?: [];
$attendanceRate = (int) (($attendanceTotals["total"] ?? 0) > 0
    ? round(((int) ($attendanceTotals["present"] ?? 0) / (int) $attendanceTotals["total"]) * 100)
    : 0);

$recentStudents = $conn->query(
    "SELECT id, name, email, course, year, status
     FROM students
     ORDER BY id DESC
     LIMIT 8"
)->fetch_all(MYSQLI_ASSOC);

$recentAttendance = fetch_recent_attendance($conn, 8);
$courseDistribution = fetch_course_distribution($conn);
$notices = dashboard_notices();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | <?php echo h(app_name()); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="dashboard-page">
    <div class="dashboard-shell">
        <aside class="dashboard-sidebar">
            <div>
                <a class="brand-mark" href="index.php"><?php echo h(app_name()); ?></a>
                <p class="sidebar-title">Admin workspace</p>
            </div>

            <nav class="dashboard-nav">
                <a class="active" href="dashboard.php">Overview</a>
                <a href="students.php">Students</a>
                <a href="attendance.php">Attendance</a>
                <a href="upload.html">Import Students</a>
            </nav>

            <div class="sidebar-footer">
                <p class="muted-text">Signed in as <?php echo h($admin["email"]); ?></p>
                <a class="ghost-link" href="auth/logout.php">Logout</a>
            </div>
        </aside>

        <main class="dashboard-main">
            <header class="topbar">
                <div class="topbar-copy">
                    <p class="eyebrow">Control center</p>
                    <h1>Admin dashboard</h1>
                    <p class="muted-text">Live student, attendance, and academic overview.</p>
                </div>
                <div class="topbar-side">
                    <div class="meta-chips">
                        <span class="meta-chip">Admin portal</span>
                        <span class="meta-chip"><?php echo h(date("d M Y")); ?></span>
                    </div>
                    <a class="primary-button compact" href="attendance.php">Mark attendance</a>
                </div>
            </header>

            <?php if ($flash): ?>
                <div class="alert <?php echo h($flash["type"]); ?>">
                    <?php echo h($flash["message"]); ?>
                </div>
            <?php endif; ?>

            <section class="stat-grid">
                <article class="stat-card">
                    <span>Total students</span>
                    <strong><?php echo h($totalStudents); ?></strong>
                    <small>Registered student accounts</small>
                </article>
                <article class="stat-card">
                    <span>Courses running</span>
                    <strong><?php echo h($totalCourses); ?></strong>
                    <small>Distinct courses in the system</small>
                </article>
                <article class="stat-card">
                    <span>Attendance today</span>
                    <strong><?php echo h($attendanceToday); ?></strong>
                    <small>Entries marked for <?php echo h(date("d M Y")); ?></small>
                </article>
                <article class="stat-card">
                    <span>Overall present rate</span>
                    <strong><?php echo h($attendanceRate); ?>%</strong>
                    <small>Across all attendance records</small>
                </article>
            </section>

            <section class="panel-grid">
                <article class="panel">
                    <div class="panel-header">
                        <div>
                            <p class="eyebrow">Quick actions</p>
                            <h2>Operational shortcuts</h2>
                        </div>
                    </div>

                    <div class="action-grid">
                        <a class="action-card" href="students.php">
                            <strong>Manage students</strong>
                            <span>Add, review, and remove student accounts.</span>
                        </a>
                        <a class="action-card" href="attendance.php">
                            <strong>Update attendance</strong>
                            <span>Save day-wise attendance with overwrite support.</span>
                        </a>
                        <a class="action-card" href="upload.html">
                            <strong>Import from CSV</strong>
                            <span>Bulk-create student accounts from a file.</span>
                        </a>
                    </div>
                </article>

                <article class="panel">
                    <div class="panel-header">
                        <div>
                            <p class="eyebrow">Distribution</p>
                            <h2>Course strength</h2>
                        </div>
                    </div>

                    <div class="metric-list">
                        <?php foreach ($courseDistribution as $courseRow): ?>
                            <div class="metric-row">
                                <span><?php echo h($courseRow["course"]); ?></span>
                                <strong><?php echo h($courseRow["total"]); ?> students</strong>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </article>
            </section>

            <section class="panel-grid">
                <article class="panel">
                    <div class="panel-header">
                        <div>
                            <p class="eyebrow">Student records</p>
                            <h2>Recently added students</h2>
                        </div>
                        <a class="text-link" href="students.php">Open full list</a>
                    </div>

                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Course</th>
                                    <th>Year</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentStudents as $student): ?>
                                    <tr>
                                        <td><?php echo h($student["id"]); ?></td>
                                        <td>
                                            <strong><?php echo h($student["name"]); ?></strong>
                                            <div class="table-subtext"><?php echo h($student["email"]); ?></div>
                                        </td>
                                        <td><?php echo h($student["course"]); ?></td>
                                        <td><?php echo h($student["year"]); ?></td>
                                        <td>
                                            <span class="status-pill <?php echo h(status_badge_class($student["status"] ?? "")); ?>">
                                                <?php echo h(normalize_student_status($student["status"] ?? "")); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </article>

                <article class="panel">
                    <div class="panel-header">
                        <div>
                            <p class="eyebrow">Attendance log</p>
                            <h2>Recent activity</h2>
                        </div>
                        <a class="text-link" href="attendance.php">Open attendance</a>
                    </div>

                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Student</th>
                                    <th>Course</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentAttendance as $entry): ?>
                                    <tr>
                                        <td><?php echo h(format_display_date($entry["date"])); ?></td>
                                        <td><?php echo h($entry["name"]); ?></td>
                                        <td><?php echo h($entry["course"] . " / " . $entry["year"]); ?></td>
                                        <td>
                                            <span class="status-pill <?php echo $entry["status"] === "Present" ? "success" : "danger"; ?>">
                                                <?php echo h($entry["status"]); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </article>
            </section>

            <section class="panel">
                <div class="panel-header">
                    <div>
                        <p class="eyebrow">Announcements</p>
                        <h2>Academic notices</h2>
                    </div>
                </div>

                <div class="notice-list">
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
            </section>
        </main>
    </div>
</body>
</html>
