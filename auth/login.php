<?php

require_once __DIR__ . "/../includes/app.php";

if (current_admin()) {
    redirect("../dashboard.php");
}

if (current_student()) {
    redirect("../student_dashboard.php");
}

$flash = consume_flash();
$oldLogin = $_SESSION["old_login"] ?? [
    "email" => "",
    "role" => "student",
];
unset($_SESSION["old_login"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | <?php echo h(app_name()); ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="auth-page">
    <div class="auth-shell">
        <div class="auth-layout">
            <aside class="auth-spotlight">
                <p class="eyebrow">Secure access</p>
                <h2>Modern campus access for students and administrators.</h2>
                <p class="muted-text">
                    Sign in to manage attendance, monitor records, and access student services from one connected portal.
                </p>

                <div class="auth-highlights">
                   
                   
                    <article class="auth-highlight">
                        <strong>Secure recovery</strong>
                        <span>Password reset is available directly from the portal.</span>
                    </article>
                </div>

                <a class="ghost-link" href="../index.php">Back to website</a>
            </aside>

            <div class="auth-card auth-card-wide">
                <a class="brand-mark" href="../index.php"><?php echo h(app_name()); ?></a>
                <h1>Sign in to your portal</h1>
                <p class="muted-text">
                    Access the student and admin dashboards from one clean login screen.
                </p>

                <?php if ($flash): ?>
                    <div class="alert <?php echo h($flash["type"]); ?>">
                        <?php echo h($flash["message"]); ?>
                    </div>
                <?php endif; ?>

                <form action="login_process.php" method="post" class="stack-form">
                    <div class="field-grid two-columns">
                        <label class="field">
                            <span>Portal</span>
                            <select name="role" required>
                                <option value="student" <?php echo ($oldLogin["role"] ?? "") === "student" ? "selected" : ""; ?>>
                                    Student
                                </option>
                                <option value="admin" <?php echo ($oldLogin["role"] ?? "") === "admin" ? "selected" : ""; ?>>
                                    Admin
                                </option>
                            </select>
                        </label>

                        <label class="field">
                            <span>Email address</span>
                            <input
                                type="email"
                                name="email"
                                value="<?php echo h($oldLogin["email"] ?? ""); ?>"
                                placeholder="name@example.com"
                                required
                            >
                        </label>
                    </div>

                    <label class="field">
                        <span>Password</span>
                        <input type="password" name="password" placeholder="Enter your password" required>
                    </label>

                    <button type="submit" class="primary-button">Login</button>
                </form>

                <div class="inline-links">
                    <a href="register.php">Create student account</a>
                    <a href="forgot_password.php">Forgot password?</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
