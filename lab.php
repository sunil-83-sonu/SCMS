<?php

require_once __DIR__ . "/includes/app.php";

$portal = portal_link();
$timings = [
    ["day" => "Monday to Friday", "time" => "9:00 AM to 6:00 PM"],
    ["day" => "Saturday", "time" => "9:00 AM to 2:00 PM"],
    ["day" => "Sunday", "time" => "Closed"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Computer Lab | <?php echo h(app_name()); ?></title>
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
                <a href="contact.php">Contact</a>
                <a class="nav-cta" href="<?php echo h($portal["href"]); ?>"><?php echo h($portal["label"]); ?></a>
            </nav>
        </div>
    </header>

    <main class="page-shell">
        <section class="page-hero">
            <p class="eyebrow">Computer lab</p>
            <h1>Digital learning and lab access schedule.</h1>
            <p>Plan your visits using the current weekly timing structure.</p>
        </section>

        <section class="panel">
            <div class="metric-list">
                <?php foreach ($timings as $timing): ?>
                    <div class="metric-row">
                        <span><?php echo h($timing["day"]); ?></span>
                        <strong><?php echo h($timing["time"]); ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <?php include __DIR__ . "/includes/site_footer.php"; ?>
</body>
</html>
