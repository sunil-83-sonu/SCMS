<?php
session_start();
include("../db/config.php");

if (isset($_POST['register'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // empty check
    if ($name == "" || $email == "" || $password == "") {
        echo "All fields required";
        exit;
    }

    // email already exists?
    $check = "SELECT * FROM students WHERE email='$email'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        echo "Email already registered";
        exit;
    }

    // password hash
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // insert student
    $insert = "INSERT INTO students (name, email, password)
               VALUES ('$name', '$email', '$hashedPassword')";

    if (mysqli_query($conn, $insert)) {
        echo "success";
    } else {
        echo "Register failed";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Register</title>
<link rel="stylesheet" href="../css/login.css">
</head>
<body class="auth-body">

<div class="auth-card">
    <h2>Student Register</h2>

    <form action="register_process.php" method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Register</button>
    </form>

    <a href="login.php">Back to Login</a>
</div>




</body>

</html>
