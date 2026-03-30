<?php

require_once __DIR__ . "/../includes/app.php";

$requestMethod = $_SERVER["REQUEST_METHOD"] ?? "GET";

if ($requestMethod !== "POST") {
    redirect("login.php");
}

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$role = $_POST["role"] ?? "";

$_SESSION["old_login"] = [
    "email" => $email,
    "role" => $role,
];

if (!in_array($role, ["student", "admin"], true) || $email === "" || $password === "") {
    set_flash("error", "Enter your role, email, and password.");
    redirect("login.php");
}

$table = $role === "admin" ? "admins" : "students";
$statement = $conn->prepare("SELECT * FROM {$table} WHERE email = ? LIMIT 1");
$statement->bind_param("s", $email);
$statement->execute();
$account = $statement->get_result()->fetch_assoc();

if (!$account || !password_matches($password, $account["password"])) {
    set_flash("error", "The login details are incorrect.");
    redirect("login.php");
}

if (
    $role === "student" &&
    strtolower(trim((string) ($account["status"] ?? "active"))) !== "active"
) {
    set_flash("warning", "This student account is not active.");
    redirect("login.php");
}

upgrade_password_if_needed(
    $conn,
    $table,
    (int) $account["id"],
    $password,
    $account["password"]
);

unset($_SESSION["old_login"]);

if ($role === "admin") {
    store_admin_session($account);
    redirect("../dashboard.php");
}

$account["status"] = normalize_student_status($account["status"] ?? "active");
store_student_session($account);
redirect("../student_dashboard.php");
