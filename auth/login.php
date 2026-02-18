<?php
session_start();
require_once "../db/config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if ($role === "admin") {
        $stmt = $conn->prepare("SELECT * FROM admins WHERE email = ? AND password = ?");
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $_SESSION['admin'] = $email;
            header("Location: ../dashboard.php");
            exit;
        } else {
            $error = "Admin email or password wrong";
        }
    }

    if ($role === "student") {
        $stmt = $conn->prepare("SELECT * FROM students WHERE email = ? AND password = ?");
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $_SESSION['student'] = $email;
            header("Location: ../student_dashboard.php");
            exit;
        } else {
            $error = "Student email or password wrong";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login | SCMS</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="auth-body">

  <div class="auth-card">
    <h2>Welcome Back 👋</h2>
    <p class="sub-text">Login to Smart College</p>

 

    <?php if (!empty($error)) { ?>
      <p class="error"><?php echo $error; ?></p>
    <?php } ?>

    <form method="post" action="login_process.php">

      <select name="role" required>
        <option value="">Select Role</option>
        <option value="student">Student</option>
        <option value="admin">Admin</option>
      </select>

      <input type="email" name="email" placeholder="Email address" required>
      <input type="password" name="password" placeholder="Password" required>

      <button type="submit">Login</button>

    </form>

    <div class="auth-links">
      <a href="register.php">Create account</a>
      <a href="forgot_password.php">Forgot password?</a>
    </div>
  </div>




</body>
</html>
