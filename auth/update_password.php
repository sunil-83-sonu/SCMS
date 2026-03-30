<?php

require_once __DIR__ . "/../includes/app.php";

$token = trim($_GET["token"] ?? "");

if ($token === "") {
    set_flash("error", "The reset link is missing or invalid.");
    redirect("forgot_password.php");
}

$resetRequest = fetch_valid_password_reset_request($conn, $token);

if (!$resetRequest) {
    set_flash("error", "This password reset link has expired.");
    redirect("forgot_password.php");
}

$flash = consume_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set New Password | <?php echo h(app_name()); ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="auth-page">
    <div class="auth-shell">
        <div class="auth-layout">
            <aside class="auth-spotlight">
                <p class="eyebrow">Finish recovery</p>
                <h2>Create a new password and restore account access.</h2>
                <p class="muted-text">
                    Complete the password reset for <?php echo h($resetRequest["email"]); ?> using a new secure password.
                </p>

                <div class="auth-highlights">
                    <article class="auth-highlight">
                        <strong>Immediate update</strong>
                        <span>The new password becomes active after submission.</span>
                    </article>
                    <article class="auth-highlight">
                        <strong>Single reset path</strong>
                        <span>The same recovery flow works across the full website.</span>
                    </article>
                </div>

                <a class="ghost-link" href="../index.php">Back to website</a>
            </aside>

            <div class="auth-card">
                <a class="brand-mark" href="../index.php"><?php echo h(app_name()); ?></a>
                <h1>Choose a new password</h1>
                <p class="muted-text">
                    Resetting password for <?php echo h($resetRequest["email"]); ?>.
                </p>

                <?php if ($flash): ?>
                    <div class="alert <?php echo h($flash["type"]); ?>">
                        <?php echo h($flash["message"]); ?>
                    </div>
                <?php endif; ?>

                <form action="update_password_process.php" method="post" class="stack-form">
                    <input type="hidden" name="token" value="<?php echo h($token); ?>">

                    <label class="field">
                        <span>New password</span>
                        <input type="password" name="password" minlength="6" placeholder="Minimum 6 characters" required>
                    </label>

                    <label class="field">
                        <span>Confirm password</span>
                        <input type="password" name="confirm_password" minlength="6" placeholder="Re-enter password" required>
                    </label>

                    <button type="submit" class="primary-button">Update password</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
