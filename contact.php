<?php

require_once __DIR__ . "/includes/app.php";

$portal = portal_link();

$requestMethod = $_SERVER["REQUEST_METHOD"] ?? "GET";

if ($requestMethod === "POST") {
    set_flash("success", "Your message has been recorded. The college office will follow up.");
    redirect("contact.php");
}

$flash = consume_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | <?php echo h(app_name()); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="site-header-inner">
            <a class="brand-mark" href="index.php"><?php echo h(app_name()); ?></a>
            <nav class="site-nav">
                <a href="index.php">Home</a>
                <a href="about.php">About</a>
                <a href="courses.php">Courses</a>
                <a class="active" href="contact.php">Contact</a>
                <a class="nav-cta" href="<?php echo h($portal["href"]); ?>"><?php echo h($portal["label"]); ?></a>
            </nav>
        </div>
    </header>

    <main class="page-shell">
        <section class="page-hero">
            <p class="eyebrow">Contact the campus</p>
            <h1>Reach the college office for admissions, academics, or support.</h1>
            <p>Use the form below to log a message through the web portal.</p>
        </section>

        <?php if ($flash): ?>
            <div class="alert <?php echo h($flash["type"]); ?>">
                <?php echo h($flash["message"]); ?>
            </div>
        <?php endif; ?>

        <section class="contact-layout">
            <form method="post" class="panel stack-form">
                <label class="field">
                    <span>Your name</span>
                    <input type="text" name="name" placeholder="Enter your name" required>
                </label>
                <label class="field">
                    <span>Email address</span>
                    <input type="email" name="email" placeholder="name@example.com" required>
                </label>
                <label class="field">
                    <span>Message</span>
                    <textarea name="message" placeholder="Write your message" required></textarea>
                </label>
                <button type="submit" class="primary-button">Send message</button>
            </form>

            <article class="contact-card">
                <p class="eyebrow">Office details</p>
                <h2>Campus contact information</h2>
                <div class="metric-list">
                    <div class="metric-row">
                        <span>Location</span>
                        <strong>Bhubaneswar, Odisha</strong>
                    </div>
                    <div class="metric-row">
                        <span>Phone</span>
                        <strong>+91 98765 43210</strong>
                    </div>
                    <div class="metric-row">
                        <span>Email</span>
                        <strong>info@nexgencollege.edu</strong>
                    </div>
                </div>
            </article>
        </section>
    </main>

    <?php include __DIR__ . "/includes/site_footer.php"; ?>
</body>
</html>
