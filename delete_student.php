<?php

require_once __DIR__ . "/includes/app.php";

require_admin();

$requestMethod = $_SERVER["REQUEST_METHOD"] ?? "GET";

if ($requestMethod !== "POST") {
    redirect("students.php");
}

$studentId = (int) ($_POST["student_id"] ?? 0);

if ($studentId <= 0) {
    set_flash("error", "Invalid student selected for deletion.");
    redirect("students.php");
}

$conn->begin_transaction();

try {
    $deleteAttendance = $conn->prepare("DELETE FROM attendance WHERE student_id = ?");
    $deleteAttendance->bind_param("i", $studentId);
    $deleteAttendance->execute();

    $deleteStudent = $conn->prepare("DELETE FROM students WHERE id = ?");
    $deleteStudent->bind_param("i", $studentId);
    $deleteStudent->execute();

    $conn->commit();
    set_flash("success", "Student account deleted successfully.");
} catch (Throwable $exception) {
    $conn->rollback();
    set_flash("error", "Student deletion failed. Please try again.");
}

redirect("students.php");
