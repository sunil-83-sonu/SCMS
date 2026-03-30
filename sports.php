<?php

require_once __DIR__ . "/includes/app.php";

$portal = portal_link();
$events = [
    ["name" => "Football", "event" => "Inter-college league fixtures"],
    ["name" => "Cricket", "event" => "Annual cricket tournament"],
    ["name" => "Basketball", "event" => "Campus championship week"],
    ["name" => "Badminton", "event" => "Department tournament"],
    ["name" => "Volleyball", "event" => "Sports day invitational"],
    ["name" => "Athletics", "event" => "Track and field meet"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sports | <?php echo h(app_name()); ?></title>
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
          
            <p class="eyebrow">Sports and events</p>
            <h1>Stay connected with campus sporting activities.</h1>
            <p>Upcoming competitions and regular sports events available to students.</p>
        </section>

        <section class="resource-grid">
            <?php foreach ($events as $event): ?>
                <article class="resource-card">
                    <h3><?php echo h($event["name"]); ?></h3>
                    <p><?php echo h($event["event"]); ?></p>
                </article>
            <?php endforeach; ?>
        </section>
    </main>

    <?php include __DIR__ . "/includes/site_footer.php"; ?>
</body>
</html>
