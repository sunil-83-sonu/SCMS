<?php
require_once "../db/config.php";

$email = $_POST['email'];
$password = $_POST['password'];
$role = $_POST['role'];

if ($role == "admin") {
  $conn->query("UPDATE admins SET password='$password' WHERE email='$email'");
}

if ($role == "student") {
  $conn->query("UPDATE students SET password='$password' WHERE email='$email'");
}

echo "Password updated successfully. <a href='login.php'>Login</a>";
