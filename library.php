<?php

require_once __DIR__ . "/includes/app.php";

$portal = portal_link();
$books = [
    "Data Structures",
    "Operating Systems",
    "Computer Networks",
    "Artificial Intelligence",
    "Machine Learning",
    "Software Engineering",
    "Database Management Systems",
    "Cloud Computing",
    "Cyber Security",
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library | <?php echo h(app_name()); ?></title>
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
            <p class="eyebrow">Library resources</p>
            <h1>Reference books and learning material.</h1>
            <p>Browse commonly used books across computing and technical subjects.</p>
        </section>

        <section class="resource-grid">
            <?php foreach ($books as $book): ?>
                <article class="resource-card">
                    <h3><?php echo h($book); ?></h3>
                    <p>Available through the <?php echo h(app_name()); ?> library catalogue.</p>
                </article>
            <?php endforeach; ?>
        </section>
    </main>

    <?php include __DIR__ . "/includes/site_footer.php"; ?>
</body>
</html>
