<?php

require_once __DIR__ . "/includes/app.php";

require_admin();

$requestMethod = $_SERVER["REQUEST_METHOD"] ?? "GET";

if ($requestMethod === "POST" && ($_POST["action"] ?? "") === "create_student") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $course = trim($_POST["course"] ?? "");
    $year = trim($_POST["year"] ?? "");
    $password = $_POST["password"] ?? "";
    $status = trim($_POST["status"] ?? "active");

    $_SESSION["old_student_form"] = [
        "name" => $name,
        "email" => $email,
        "course" => $course,
        "year" => $year,
        "status" => $status,
    ];

    if ($name === "" || $email === "" || $course === "" || $year === "" || $password === "") {
        set_flash("error", "Enter all student fields before saving.");
        redirect("students.php");
    }

    $duplicateCheck = $conn->prepare("SELECT id FROM students WHERE email = ? LIMIT 1");
    $duplicateCheck->bind_param("s", $email);
    $duplicateCheck->execute();

    if ($duplicateCheck->get_result()->fetch_assoc()) {
        set_flash("error", "A student with this email already exists.");
        redirect("students.php");
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $insertStatement = $conn->prepare(
        "INSERT INTO students (name, email, password, status, course, year)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $insertStatement->bind_param("ssssss", $name, $email, $passwordHash, $status, $course, $year);
    $insertStatement->execute();

    unset($_SESSION["old_student_form"]);
    set_flash("success", "Student account created successfully.");
    redirect("students.php");
}

$flash = consume_flash();
$oldStudentForm = $_SESSION["old_student_form"] ?? [
    "name" => "",
    "email" => "",
    "course" => "",
    "year" => "",
    "status" => "active",
];
unset($_SESSION["old_student_form"]);

$students = $conn->query(
    "SELECT
        students.id,
        students.name,
        students.email,
        students.course,
        students.year,
        students.status,
        COALESCE(attendance_stats.total_classes, 0) AS total_classes,
        COALESCE(attendance_stats.present_classes, 0) AS present_classes
     FROM students
     LEFT JOIN (
         SELECT
             student_id,
             COUNT(*) AS total_classes,
             SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) AS present_classes
         FROM attendance
         GROUP BY student_id
     ) AS attendance_stats ON attendance_stats.student_id = students.id
     ORDER BY students.id DESC"
)->fetch_all(MYSQLI_ASSOC);

$studentCount = count($students);
$activeCount = 0;

foreach ($students as $studentRow) {
    if (strtolower(trim((string) ($studentRow["status"] ?? "active"))) === "active") {
        $activeCount++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students | <?php echo h(app_name()); ?></title>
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
                <a class="active" href="students.php">Students</a>
                <a href="attendance.php">Attendance</a>
                <a href="upload.html">Import Students</a>
            </nav>

            <div class="sidebar-footer">
                <a class="ghost-link" href="auth/logout.php">Logout</a>
            </div>
        </aside>

        <main class="dashboard-main">
            <header class="topbar">
                <div class="topbar-copy">
                    <p class="eyebrow">Student management</p>
                    <h1>Students</h1>
                    <p class="muted-text">Create student accounts and review attendance coverage.</p>
                </div>
                <div class="topbar-side">
                    <div class="meta-chips">
                        <span class="meta-chip"><?php echo h($studentCount); ?> records</span>
                        <span class="meta-chip"><?php echo h($activeCount); ?> active</span>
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
                    <span>Total students</span>
                    <strong><?php echo h($studentCount); ?></strong>
                    <small>Student accounts in the system</small>
                </article>
                <article class="stat-card">
                    <span>Active accounts</span>
                    <strong><?php echo h($activeCount); ?></strong>
                    <small>Students currently marked active</small>
                </article>
                <article class="stat-card">
                    <span>Inactive accounts</span>
                    <strong><?php echo h($studentCount - $activeCount); ?></strong>
                    <small>Accounts that cannot log in</small>
                </article>
            </section>

            <section class="panel-grid">
                <article class="panel">
                    <div class="panel-header">
                        <div>
                            <p class="eyebrow">Create account</p>
                            <h2>Add a new student</h2>
                        </div>
                    </div>

                    <form method="post" class="stack-form">
                        <input type="hidden" name="action" value="create_student">

                        <div class="field-grid two-columns">
                            <label class="field">
                                <span>Full name</span>
                                <input type="text" name="name" value="<?php echo h($oldStudentForm["name"]); ?>" required>
                            </label>
                            <label class="field">
                                <span>Email address</span>
                                <input type="email" name="email" value="<?php echo h($oldStudentForm["email"]); ?>" required>
                            </label>
                        </div>

                        <div class="field-grid three-columns">
                            <label class="field">
                                <span>Course</span>
                                <input type="text" name="course" value="<?php echo h($oldStudentForm["course"]); ?>" placeholder="BCA" required>
                            </label>
                            <label class="field">
                                <span>Admission year</span>
                                <input type="number" name="year" min="2020" max="2035" value="<?php echo h($oldStudentForm["year"]); ?>" required>
                            </label>
                            <label class="field">
                                <span>Status</span>
                                <select name="status">
                                    <option value="active" <?php echo strtolower($oldStudentForm["status"]) === "active" ? "selected" : ""; ?>>Active</option>
                                    <option value="inactive" <?php echo strtolower($oldStudentForm["status"]) === "inactive" ? "selected" : ""; ?>>Inactive</option>
                                </select>
                            </label>
                        </div>

                        <label class="field">
                            <span>Initial password</span>
                            <input type="password" name="password" minlength="6" placeholder="Set an initial password" required>
                        </label>

                        <button type="submit" class="primary-button">Save student</button>
                    </form>
                </article>

                <article class="panel">
                    <div class="panel-header">
                        <div>
                            <p class="eyebrow">Bulk tools</p>
                            <h2>Batch operations</h2>
                        </div>
                    </div>

                    <div class="action-grid">
                        <a class="action-card" href="upload.html">
                            <strong>Import students</strong>
                            <span>Upload a CSV file to create multiple student accounts.</span>
                        </a>
                        <a class="action-card" href="attendance.php">
                            <strong>Mark attendance</strong>
                            <span>Record a full day's attendance for all students.</span>
                        </a>
                    </div>
                </article>
            </section>

            <section class="panel">
                <div class="panel-header">
                    <div>
                        <p class="eyebrow">Directory</p>
                        <h2>All students</h2>
                    </div>
                    <input
                        type="search"
                        class="table-search"
                        data-table-filter="student-directory"
                        placeholder="Search by name, email, course, or year"
                    >
                </div>

                <div class="table-wrap">
                    <table class="data-table" id="student-directory">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Year</th>
                                <th>Attendance</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $studentRow): ?>
                                <?php
                                $attendancePercentage = (int) ($studentRow["total_classes"] > 0
                                    ? round(((int) $studentRow["present_classes"] / (int) $studentRow["total_classes"]) * 100)
                                    : 0);
                                ?>
                                <tr>
                                    <td><?php echo h($studentRow["id"]); ?></td>
                                    <td>
                                        <strong><?php echo h($studentRow["name"]); ?></strong>
                                        <div class="table-subtext"><?php echo h($studentRow["email"]); ?></div>
                                    </td>
                                    <td><?php echo h($studentRow["course"]); ?></td>
                                    <td><?php echo h($studentRow["year"]); ?></td>
                                    <td><?php echo h($attendancePercentage); ?>%</td>
                                    <td>
                                        <span class="status-pill <?php echo h(status_badge_class($studentRow["status"] ?? "")); ?>">
                                            <?php echo h(normalize_student_status($studentRow["status"] ?? "")); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <form action="delete_student.php" method="post" onsubmit="return confirm('Delete this student account?');">
                                            <input type="hidden" name="student_id" value="<?php echo h($studentRow["id"]); ?>">
                                            <button type="submit" class="danger-button compact">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
