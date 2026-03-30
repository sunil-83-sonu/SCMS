<?php

date_default_timezone_set("Asia/Kolkata");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../db/config.php";

function app_name(): string
{
    return "NexGen College";
}

function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function redirect(string $path): void
{
    header("Location: {$path}");
    exit;
}

function set_flash(string $type, string $message): void
{
    $_SESSION["flash"] = [
        "type" => $type,
        "message" => $message,
    ];
}

function consume_flash(): ?array
{
    if (!isset($_SESSION["flash"])) {
        return null;
    }

    $flash = $_SESSION["flash"];
    unset($_SESSION["flash"]);

    return $flash;
}

function current_student(): ?array
{
    if (!isset($_SESSION["student"])) {
        return null;
    }

    if (is_array($_SESSION["student"])) {
        return $_SESSION["student"];
    }

    if (is_string($_SESSION["student"]) && $_SESSION["student"] !== "") {
        global $conn;

        $statement = $conn->prepare(
            "SELECT id, name, email, course, year, status
             FROM students
             WHERE email = ?
             LIMIT 1"
        );
        $statement->bind_param("s", $_SESSION["student"]);
        $statement->execute();
        $student = $statement->get_result()->fetch_assoc();

        if ($student) {
            $student["status"] = normalize_student_status($student["status"] ?? "active");
            store_student_session($student);
            return $_SESSION["student"];
        }
    }

    unset($_SESSION["student"]);
    return null;
}

function current_admin(): ?array
{
    if (!isset($_SESSION["admin"])) {
        return null;
    }

    if (is_array($_SESSION["admin"])) {
        return $_SESSION["admin"];
    }

    if (is_string($_SESSION["admin"]) && $_SESSION["admin"] !== "") {
        global $conn;

        $statement = $conn->prepare(
            "SELECT id, email FROM admins WHERE email = ? LIMIT 1"
        );
        $statement->bind_param("s", $_SESSION["admin"]);
        $statement->execute();
        $admin = $statement->get_result()->fetch_assoc();

        if ($admin) {
            store_admin_session($admin);
            return $_SESSION["admin"];
        }
    }

    unset($_SESSION["admin"]);
    return null;
}

function portal_link(): array
{
    if (current_admin()) {
        return [
            "href" => "dashboard.php",
            "label" => "Dashboard",
        ];
    }

    if (current_student()) {
        return [
            "href" => "student_dashboard.php",
            "label" => "Dashboard",
        ];
    }

    return [
        "href" => "auth/login.php",
        "label" => "Login",
    ];
}

function store_student_session(array $student): void
{
    $_SESSION["student"] = [
        "id" => (int) $student["id"],
        "name" => $student["name"],
        "email" => $student["email"],
        "course" => $student["course"] ?? "",
        "year" => $student["year"] ?? "",
        "status" => normalize_student_status($student["status"] ?? "active"),
    ];
}

function store_admin_session(array $admin): void
{
    $_SESSION["admin"] = [
        "id" => (int) $admin["id"],
        "email" => $admin["email"],
    ];
}

function require_student(string $loginPath = "auth/login.php"): array
{
    $student = current_student();

    if ($student === null) {
        redirect($loginPath);
    }

    return $student;
}

function require_admin(string $loginPath = "auth/login.php"): array
{
    $admin = current_admin();

    if ($admin === null) {
        redirect($loginPath);
    }

    return $admin;
}

function normalize_student_status(?string $status): string
{
    $status = trim((string) $status);

    if ($status === "") {
        return "Active";
    }

    return ucfirst(strtolower($status));
}

function status_badge_class(?string $status): string
{
    $normalized = strtolower(trim((string) $status));

    return $normalized === "active" ? "success" : "warning";
}

function password_matches(string $plainPassword, string $storedPassword): bool
{
    $passwordInfo = password_get_info($storedPassword);

    if (($passwordInfo["algo"] ?? 0) !== 0) {
        return password_verify($plainPassword, $storedPassword);
    }

    return hash_equals($storedPassword, $plainPassword);
}

function upgrade_password_if_needed(
    mysqli $conn,
    string $table,
    int $id,
    string $plainPassword,
    string $storedPassword
): void {
    $passwordInfo = password_get_info($storedPassword);

    if (
        ($passwordInfo["algo"] ?? 0) !== 0 &&
        !password_needs_rehash($storedPassword, PASSWORD_DEFAULT)
    ) {
        return;
    }

    if (!in_array($table, ["admins", "students"], true)) {
        return;
    }

    $newPasswordHash = password_hash($plainPassword, PASSWORD_DEFAULT);
    $statement = $conn->prepare("UPDATE {$table} SET password = ? WHERE id = ?");
    $statement->bind_param("si", $newPasswordHash, $id);
    $statement->execute();
}

function fetch_student_by_id(mysqli $conn, int $studentId): ?array
{
    $statement = $conn->prepare(
        "SELECT id, name, email, course, year, status FROM students WHERE id = ? LIMIT 1"
    );
    $statement->bind_param("i", $studentId);
    $statement->execute();
    $result = $statement->get_result();
    $student = $result->fetch_assoc();

    if (!$student) {
        return null;
    }

    $student["status"] = normalize_student_status($student["status"] ?? "");

    return $student;
}

function fetch_student_attendance_summary(mysqli $conn, int $studentId): array
{
    $statement = $conn->prepare(
        "SELECT
            COUNT(*) AS total,
            SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) AS present,
            SUM(CASE WHEN status = 'Absent' THEN 1 ELSE 0 END) AS absent
         FROM attendance
         WHERE student_id = ?"
    );
    $statement->bind_param("i", $studentId);
    $statement->execute();
    $summary = $statement->get_result()->fetch_assoc() ?: [];

    $total = (int) ($summary["total"] ?? 0);
    $present = (int) ($summary["present"] ?? 0);
    $absent = (int) ($summary["absent"] ?? 0);

    return [
        "total" => $total,
        "present" => $present,
        "absent" => $absent,
        "percentage" => $total > 0 ? round(($present / $total) * 100, 1) : 0,
    ];
}

function fetch_student_attendance_rows(
    mysqli $conn,
    int $studentId,
    int $limit = 8
): array {
    $statement = $conn->prepare(
        "SELECT date, status
         FROM attendance
         WHERE student_id = ?
         ORDER BY date DESC, id DESC
         LIMIT ?"
    );
    $statement->bind_param("ii", $studentId, $limit);
    $statement->execute();

    return $statement->get_result()->fetch_all(MYSQLI_ASSOC);
}

function fetch_recent_attendance(mysqli $conn, int $limit = 8): array
{
    $statement = $conn->prepare(
        "SELECT
            attendance.date,
            attendance.status,
            students.name,
            students.course,
            students.year
         FROM attendance
         INNER JOIN students ON students.id = attendance.student_id
         ORDER BY attendance.date DESC, attendance.id DESC
         LIMIT ?"
    );
    $statement->bind_param("i", $limit);
    $statement->execute();

    return $statement->get_result()->fetch_all(MYSQLI_ASSOC);
}

function fetch_course_distribution(mysqli $conn): array
{
    $result = $conn->query(
        "SELECT course, COUNT(*) AS total
         FROM students
         GROUP BY course
         ORDER BY total DESC, course ASC"
    );

    return $result->fetch_all(MYSQLI_ASSOC);
}

function format_display_date(string $date): string
{
    $timestamp = strtotime($date);

    if ($timestamp === false) {
        return $date;
    }

    return date("d M Y", $timestamp);
}

function fetch_valid_password_reset_request(mysqli $conn, string $token): ?array
{
    $statement = $conn->prepare(
        "SELECT email, role, expires_at
         FROM password_reset_tokens
         WHERE token = ?
         LIMIT 1"
    );
    $statement->bind_param("s", $token);
    $statement->execute();
    $resetRequest = $statement->get_result()->fetch_assoc();

    if (!$resetRequest) {
        return null;
    }

    $expiresAt = strtotime((string) ($resetRequest["expires_at"] ?? ""));

    if ($expiresAt === false || $expiresAt <= time()) {
        $deleteStatement = $conn->prepare(
            "DELETE FROM password_reset_tokens WHERE token = ?"
        );
        $deleteStatement->bind_param("s", $token);
        $deleteStatement->execute();

        return null;
    }

    return $resetRequest;
}

function dashboard_notices(): array
{
    return [
        [
            "title" => "Mid-semester examinations begin from 18 March 2026",
            "date" => "2026-03-18",
            "status" => "Scheduled",
        ],
        [
            "title" => "Annual project showcase registrations close on 25 March 2026",
            "date" => "2026-03-25",
            "status" => "Open",
        ],
        [
            "title" => "Library digital access has been extended for all departments",
            "date" => "2026-03-05",
            "status" => "Live",
        ],
    ];
}
