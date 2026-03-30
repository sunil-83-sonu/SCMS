<?php

require_once __DIR__ . "/includes/app.php";

require_admin();

$requestMethod = $_SERVER["REQUEST_METHOD"] ?? "GET";
$selectedDate = $_GET["date"] ?? $_POST["attendance_date"] ?? date("Y-m-d");

if ($requestMethod === "POST" && ($_POST["action"] ?? "") === "save_attendance") {
    $attendancePayload = $_POST["attendance"] ?? [];

    if ($selectedDate === "" || !strtotime($selectedDate)) {
        set_flash("error", "Select a valid attendance date.");
        redirect("attendance.php");
    }

    if (!is_array($attendancePayload) || $attendancePayload === []) {
        set_flash("error", "Mark attendance for at least one student.");
        redirect("attendance.php?date=" . urlencode($selectedDate));
    }

    $deleteStatement = $conn->prepare(
        "DELETE FROM attendance WHERE student_id = ? AND date = ?"
    );
    $insertStatement = $conn->prepare(
        "INSERT INTO attendance (student_id, status, date) VALUES (?, ?, ?)"
    );

    $conn->begin_transaction();

    try {
        foreach ($attendancePayload as $studentId => $status) {
            $studentId = (int) $studentId;

            if (!in_array($status, ["Present", "Absent"], true) || $studentId <= 0) {
                continue;
            }

            $deleteStatement->bind_param("is", $studentId, $selectedDate);
            $deleteStatement->execute();

            $insertStatement->bind_param("iss", $studentId, $status, $selectedDate);
            $insertStatement->execute();
        }

        $conn->commit();
        set_flash("success", "Attendance saved for " . format_display_date($selectedDate) . ".");
    } catch (Throwable $exception) {
        $conn->rollback();
        set_flash("error", "Attendance could not be saved. Please try again.");
    }

    redirect("attendance.php?date=" . urlencode($selectedDate));
}

$flash = consume_flash();

$studentRows = $conn->query(
    "SELECT id, name, email, course, year, status
     FROM students
     ORDER BY course ASC, name ASC"
)->fetch_all(MYSQLI_ASSOC);

$attendanceStatement = $conn->prepare(
    "SELECT student_id, status FROM attendance WHERE date = ?"
);
$attendanceStatement->bind_param("s", $selectedDate);
$attendanceStatement->execute();
$attendanceMap = [];

foreach ($attendanceStatement->get_result()->fetch_all(MYSQLI_ASSOC) as $entry) {
    $attendanceMap[(int) $entry["student_id"]] = $entry["status"];
}

$summaryStatement = $conn->prepare(
    "SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) AS present,
        SUM(CASE WHEN status = 'Absent' THEN 1 ELSE 0 END) AS absent
     FROM attendance
     WHERE date = ?"
);
$summaryStatement->bind_param("s", $selectedDate);
$summaryStatement->execute();
$summary = $summaryStatement->get_result()->fetch_assoc() ?: [];

$recentAttendance = fetch_recent_attendance($conn, 10);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance | <?php echo h(app_name()); ?></title>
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
                <a href="dashboard.php">Overview</a>
                <a href="students.php">Students</a>
                <a class="active" href="attendance.php">Attendance</a>
                <a href="upload.html">Import Students</a>
            </nav>

            <div class="sidebar-footer">
                <a class="ghost-link" href="auth/logout.php">Logout</a>
            </div>
        </aside>

        <main class="dashboard-main">
            <header class="topbar">
                <div class="topbar-copy">
                    <p class="eyebrow">Attendance management</p>
                    <h1>Attendance</h1>
                    <p class="muted-text">Save or overwrite attendance records for a selected date.</p>
                </div>
                <div class="topbar-side">
                    <div class="meta-chips">
                        <span class="meta-chip"><?php echo h(format_display_date($selectedDate)); ?></span>
                        <span class="meta-chip"><?php echo h((int) ($summary["total"] ?? 0)); ?> marked</span>
                    </div>
                    <a class="primary-button compact" href="dashboard.php">Back to dashboard</a>
                </div>
            </header>

            <?php if ($flash): ?>
                <div class="alert <?php echo h($flash["type"]); ?>">
                    <?php echo h($flash["message"]); ?>
                </div>
            <?php endif; ?>

            <section class="stat-grid">
                <article class="stat-card">
                    <span>Date selected</span>
                    <strong><?php echo h(format_display_date($selectedDate)); ?></strong>
                    <small>Attendance register currently open</small>
                </article>
                <article class="stat-card">
                    <span>Marked entries</span>
                    <strong><?php echo h((int) ($summary["total"] ?? 0)); ?></strong>
                    <small>Students marked for this date</small>
                </article>
                <article class="stat-card">
                    <span>Present</span>
                    <strong><?php echo h((int) ($summary["present"] ?? 0)); ?></strong>
                    <small>Present count on the selected date</small>
                </article>
                <article class="stat-card">
                    <span>Absent</span>
                    <strong><?php echo h((int) ($summary["absent"] ?? 0)); ?></strong>
                    <small>Absent count on the selected date</small>
                </article>
            </section>

            <section class="panel">
                <div class="panel-header">
                    <div>
                        <p class="eyebrow">Register</p>
                        <h2>Mark daily attendance</h2>
                    </div>
                    <form method="get" class="date-switcher">
                        <input type="date" name="date" value="<?php echo h($selectedDate); ?>">
                        <button type="submit" class="primary-button compact">Load date</button>
                    </form>
                </div>

                <form method="post" class="stack-form">
                    <input type="hidden" name="action" value="save_attendance">

                    <div class="field-grid single-column">
                        <label class="field max-field">
                            <span>Attendance date</span>
                            <input type="date" name="attendance_date" value="<?php echo h($selectedDate); ?>" required>
                        </label>
                    </div>

                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Course</th>
                                    <th>Present</th>
                                    <th>Absent</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($studentRows as $studentRow): ?>
                                    <?php $selectedStatus = $attendanceMap[(int) $studentRow["id"]] ?? ""; ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo h($studentRow["name"]); ?></strong>
                                            <div class="table-subtext"><?php echo h($studentRow["email"]); ?></div>
                                        </td>
                                        <td><?php echo h($studentRow["course"] . " / " . $studentRow["year"]); ?></td>
                                        <td>
                                            <label class="inline-radio">
                                                <input
                                                    type="radio"
                                                    name="attendance[<?php echo h($studentRow["id"]); ?>]"
                                                    value="Present"
                                                    <?php echo $selectedStatus === "Present" ? "checked" : ""; ?>
                                                    required
                                                >
                                                <span>Present</span>
                                            </label>
                                        </td>
                                        <td>
                                            <label class="inline-radio">
                                                <input
                                                    type="radio"
                                                    name="attendance[<?php echo h($studentRow["id"]); ?>]"
                                                    value="Absent"
                                                    <?php echo $selectedStatus === "Absent" ? "checked" : ""; ?>
                                                    required
                                                >
                                                <span>Absent</span>
                                            </label>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <button type="submit" class="primary-button">Save attendance</button>
                </form>
            </section>

            <section class="panel">
                <div class="panel-header">
                    <div>
                        <p class="eyebrow">Recent entries</p>
                        <h2>Latest attendance activity</h2>
                    </div>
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
            </section>
        </main>
    </div>
</body>
</html>
