<?php

require_once __DIR__ . "/../includes/app.php";

$requestMethod = $_SERVER["REQUEST_METHOD"] ?? "GET";

if ($requestMethod !== "POST") {
    redirect("forgot_password.php");
}

$email = trim($_POST["email"] ?? "");
$role = $_POST["role"] ?? "";

$_SESSION["old_reset"] = [
    "email" => $email,
    "role" => $role,
];

if (!in_array($role, ["student", "admin"], true) || $email === "") {
    set_flash("error", "Enter both the email and portal type.");
    redirect("forgot_password.php");
}

$table = $role === "admin" ? "admins" : "students";
$statement = $conn->prepare("SELECT id FROM {$table} WHERE email = ? LIMIT 1");
$statement->bind_param("s", $email);
$statement->execute();

if (!$statement->get_result()->fetch_assoc()) {
    set_flash("error", "No account was found with that email in the selected portal.");
    redirect("forgot_password.php");
}

$deleteTokens = $conn->prepare(
    "DELETE FROM password_reset_tokens WHERE email = ? AND role = ?"
);
$deleteTokens->bind_param("ss", $email, $role);
$deleteTokens->execute();

$token = bin2hex(random_bytes(32));
$expiresAt = date("Y-m-d H:i:s", time() + 900);

$insertToken = $conn->prepare(
    "INSERT INTO password_reset_tokens (email, role, token, expires_at)
     VALUES (?, ?, ?, ?)"
);
$insertToken->bind_param("ssss", $email, $role, $token, $expiresAt);
$insertToken->execute();

unset($_SESSION["old_reset"]);
redirect("update_password.php?token=" . urlencode($token));
