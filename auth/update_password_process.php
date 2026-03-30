<?php

require_once __DIR__ . "/../includes/app.php";

$requestMethod = $_SERVER["REQUEST_METHOD"] ?? "GET";

if ($requestMethod !== "POST") {
    redirect("forgot_password.php");
}

$token = trim($_POST["token"] ?? "");
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirm_password"] ?? "";

if ($token === "") {
    set_flash("error", "The reset token is missing.");
    redirect("forgot_password.php");
}

if ($password === "" || $confirmPassword === "") {
    set_flash("error", "Enter and confirm the new password.");
    redirect("update_password.php?token=" . urlencode($token));
}

if ($password !== $confirmPassword) {
    set_flash("error", "The password confirmation does not match.");
    redirect("update_password.php?token=" . urlencode($token));
}

if (strlen($password) < 6) {
    set_flash("error", "Password must be at least 6 characters long.");
    redirect("update_password.php?token=" . urlencode($token));
}

$resetRequest = fetch_valid_password_reset_request($conn, $token);

if (!$resetRequest) {
    set_flash("error", "The password reset request is no longer valid.");
    redirect("forgot_password.php");
}

$table = $resetRequest["role"] === "admin" ? "admins" : "students";
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$updateStatement = $conn->prepare("UPDATE {$table} SET password = ? WHERE email = ?");
$updateStatement->bind_param("ss", $passwordHash, $resetRequest["email"]);
$updateStatement->execute();

$deleteTokens = $conn->prepare(
    "DELETE FROM password_reset_tokens WHERE email = ? AND role = ?"
);
$deleteTokens->bind_param("ss", $resetRequest["email"], $resetRequest["role"]);
$deleteTokens->execute();

set_flash("success", "Password updated successfully. Log in with the new password.");
redirect("login.php");
