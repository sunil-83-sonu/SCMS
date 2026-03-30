<?php

require_once __DIR__ . "/../includes/app.php";

$requestMethod = $_SERVER["REQUEST_METHOD"] ?? "GET";

if ($requestMethod !== "POST") {
    redirect("register.php");
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$course = trim($_POST["course"] ?? "");
$year = trim($_POST["year"] ?? "");
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirm_password"] ?? "";

$_SESSION["old_register"] = [
    "name" => $name,
    "email" => $email,
    "course" => $course,
    "year" => $year,
];

if (
    $name === "" ||
    $email === "" ||
    $course === "" ||
    $year === "" ||
    $password === "" ||
    $confirmPassword === ""
) {
    set_flash("error", "Fill in all fields to create the account.");
    redirect("register.php");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash("error", "Enter a valid email address.");
    redirect("register.php");
}

$allowedCourses = ["BCA", "B.Sc", "B.Com", "B.Tech", "MCA", "M.Sc"];

if (!in_array($course, $allowedCourses, true)) {
    set_flash("error", "Select a valid course.");
    redirect("register.php");
}

if (!preg_match('/^\d{4}$/', $year) || (int) $year < 2020 || (int) $year > 2035) {
    set_flash("error", "Enter a valid admission year.");
    redirect("register.php");
}

if (strlen($password) < 6) {
    set_flash("error", "Password must be at least 6 characters long.");
    redirect("register.php");
}

if ($password !== $confirmPassword) {
    set_flash("error", "Password and confirm password do not match.");
    redirect("register.php");
}

$duplicateCheck = $conn->prepare("SELECT id FROM students WHERE email = ? LIMIT 1");
$duplicateCheck->bind_param("s", $email);
$duplicateCheck->execute();

if ($duplicateCheck->get_result()->fetch_assoc()) {
    set_flash("error", "An account with this email already exists.");
    redirect("register.php");
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$status = "active";

$insertStatement = $conn->prepare(
    "INSERT INTO students (name, email, password, status, course, year)
     VALUES (?, ?, ?, ?, ?, ?)"
);
$insertStatement->bind_param("ssssss", $name, $email, $passwordHash, $status, $course, $year);
$insertStatement->execute();

unset($_SESSION["old_register"]);
set_flash("success", "Account created successfully. Please log in.");
redirect("login.php");
