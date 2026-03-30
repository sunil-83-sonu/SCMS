<?php

require_once __DIR__ . "/../includes/app.php";

if (current_admin()) {
    redirect("../dashboard.php");
}

if (current_student()) {
    redirect("../student_dashboard.php");
}

$flash = consume_flash();
$oldRegister = $_SESSION["old_register"] ?? [
    "name" => "",
    "email" => "",
    "course" => "",
    "year" => "",
];
unset($_SESSION["old_register"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | <?php echo h(app_name()); ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="auth-page">
    <div class="auth-shell">
        <div class="auth-layout">
            <aside class="auth-spotlight">
                <p class="eyebrow">Student onboarding</p>
                <h2>Register a student profile with course and year details.</h2>
                <p class="muted-text">
                    Create a structured account that works immediately with the student dashboard and attendance system.
                </p>

                <div class="auth-highlights">
                    <article class="auth-highlight">
                        <strong>Course-ready</strong>
                        <span>Store programme and batch information from the start.</span>
                    </article>
                    <article class="auth-highlight">
                        <strong>Dashboard enabled</strong>
                        <span>New students can access profile and attendance after login.</span>
                    </article>
                    <article class="auth-highlight">
                        <strong>Professional records</strong>
                        <span>Registration follows the same clean workflow as the admin portal.</span>
                    </article>
                </div>

                <a class="ghost-link" href="../index.php">Back to website</a>
            </aside>

            <div class="auth-card auth-card-wide">
                <a class="brand-mark" href="../index.php"><?php echo h(app_name()); ?></a>
                <h1>Create a student account</h1>
                <p class="muted-text">
                    Register a new student profile with course and admission year details.
                </p>

                <?php if ($flash): ?>
                    <div class="alert <?php echo h($flash["type"]); ?>">
                        <?php echo h($flash["message"]); ?>
                    </div>
                <?php endif; ?>

                <form action="Register_process.php" method="post" class="stack-form">
                    <div class="field-grid two-columns">
                        <label class="field">
                            <span>Full name</span>
                            <input
                                type="text"
                                name="name"
                                value="<?php echo h($oldRegister["name"] ?? ""); ?>"
                                placeholder="Student full name"
                                required
                            >
                        </label>

                        <label class="field">
                            <span>Email address</span>
                            <input
                                type="email"
                                name="email"
                                value="<?php echo h($oldRegister["email"] ?? ""); ?>"
                                placeholder="student@example.com"
                                required
                            >
                        </label>
                    </div>

                    <div class="field-grid two-columns">
                        <label class="field">
                            <span>Course</span>
                            <select name="course" required>
                                <option value="">Select course</option>
                                <?php
                                $courses = ["BCA", "B.Sc", "B.Com", "B.Tech", "MCA", "M.Sc"];
                                foreach ($courses as $courseOption):
                                ?>
                                    <option value="<?php echo h($courseOption); ?>" <?php echo ($oldRegister["course"] ?? "") === $courseOption ? "selected" : ""; ?>>
                                        <?php echo h($courseOption); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </label>

                        <label class="field">
                            <span>Admission year</span>
                            <input
                                type="number"
                                name="year"
                                min="2020"
                                max="2035"
                                value="<?php echo h($oldRegister["year"] ?? ""); ?>"
                                placeholder="2026"
                                required
                            >
                        </label>
                    </div>

                    <div class="field-grid two-columns">
                        <label class="field">
                            <span>Password</span>
                            <input type="password" name="password" minlength="6" placeholder="Minimum 6 characters" required>
                        </label>

                        <label class="field">
                            <span>Confirm password</span>
                            <input type="password" name="confirm_password" minlength="6" placeholder="Re-enter password" required>
                        </label>
                    </div>

                    <button type="submit" class="primary-button">Create account</button>
                </form>

                <div class="inline-links single">
                    <a href="login.php">Back to login</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
