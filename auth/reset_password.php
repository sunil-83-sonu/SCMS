<?php
require_once "../db/config.php";

$email = $_POST['email'];

// admin check
$admin = $conn->query("SELECT * FROM admins WHERE email='$email'");
$student = $conn->query("SELECT * FROM students WHERE email='$email'");

if ($admin->num_rows == 1) {
  header("Location: update_password.php?email=$email&role=admin");
  exit();
}

if ($student->num_rows == 1) {
  header("Location: update_password.php?email=$email&role=student");
  exit();
}

echo "Email not found";
