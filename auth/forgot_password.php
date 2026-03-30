<?php

require_once __DIR__ . "/../includes/app.php";

$flash = consume_flash();
$oldReset = $_SESSION["old_reset"] ?? [
    "email" => "",
    "role" => "student",
];
unset($_SESSION["old_reset"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | <?php echo h(app_name()); ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="auth-page">
    <div class="auth-shell">
        <div class="auth-layout">
            <aside class="auth-spotlight">
                <p class="eyebrow">Password recovery</p>
                <h2>Reset access without leaving the portal.</h2>
                <p class="muted-text">
                    Choose the correct portal and email to generate a secure reset request for the account.
                </p>

                <div class="auth-highlights">
                    <article class="auth-highlight">
                        <strong>Student and admin support</strong>
                        <span>Recover access for either account type.</span>
                    </article>
                    <article class="auth-highlight">
                        <strong>Token-based reset</strong>
                        <span>Recovery is handled through a secure reset flow.</span>
                    </article>
                </div>

                <a class="ghost-link" href="../index.php">Back to website</a>
            </aside>

            <div class="auth-card">
                <a class="brand-mark" href="../index.php"><?php echo h(app_name()); ?></a>
                <h1>Reset your password</h1>
                <p class="muted-text">
                    Choose the portal type and registered email to continue.
                </p>

                <?php if ($flash): ?>
                    <div class="alert <?php echo h($flash["type"]); ?>">
                        <?php echo h($flash["message"]); ?>
                    </div>
                <?php endif; ?>

                <form action="forget_process.php" method="post" class="stack-form">
                    <label class="field">
                        <span>Portal</span>
                        <select name="role" required>
                            <option value="student" <?php echo ($oldReset["role"] ?? "") === "student" ? "selected" : ""; ?>>
                                Student
                            </option>
                            <option value="admin" <?php echo ($oldReset["role"] ?? "") === "admin" ? "selected" : ""; ?>>
                                Admin
                            </option>
                        </select>
                    </label>

                    <label class="field">
                        <span>Registered email</span>
                        <input
                            type="email"
                            name="email"
                            value="<?php echo h($oldReset["email"] ?? ""); ?>"
                            placeholder="name@example.com"
                            required
                        >
                    </label>

                    <button type="submit" class="primary-button">Continue</button>
                </form>

                <div class="inline-links single">
                    <a href="login.php">Back to login</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
