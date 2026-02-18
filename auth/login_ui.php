<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Smart College Login</title>
<link rel="stylesheet" href="../css/login.css">
</head>
<body>

<div class="login-card">
    <h2>Welcome Back 👋</h2>
    <p class="subtitle">Smart College Portal</p>

    <div class="toggle">
        <button id="studentBtn" class="active" onclick="setRole('student')">Student</button>
        <button id="adminBtn" onclick="setRole('admin')">Admin</button>
    </div>

    <form action="login.php" method="POST">
        <input type="hidden" name="role" id="role" value="student">

        <input type="email" name="email" placeholder="Email address" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" class="login-btn">Login</button>
    </form>

    <div class="links">
        <a href="register.php">Register</a> |
        <a href="#">Forgot Password?</a>
    </div>
</div>

<script>
function setRole(role) {
    document.getElementById("role").value = role;
    document.getElementById("studentBtn").classList.remove("active");
    document.getElementById("adminBtn").classList.remove("active");

    if (role === "student") {
        document.getElementById("studentBtn").classList.add("active");
    } else {
        document.getElementById("adminBtn").classList.add("active");
    }
}
</script>

</body>
</html>
