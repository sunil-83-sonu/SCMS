<?php

$requestMethod = $_SERVER["REQUEST_METHOD"] ?? "GET";

if ($requestMethod === "POST") {
    $_POST["role"] = "admin";
    require __DIR__ . "/login_process.php";
    return;
}

require_once __DIR__ . "/../includes/app.php";

redirect("login.php");
