<?php

require_once __DIR__ . "/includes/app.php";

$portal = portal_link();
$courses = [
    "bca" => [
        "title" => "BCA",
        "duration" => "3 years",
        "streams" => ["Software Development", "Web Technologies", "Data Analytics"],
    ],
    "bsc" => [
        "title" => "B.Sc",
        "duration" => "3 years",
        "streams" => ["Computer Science", "Mathematics", "Physics", "Chemistry"],
    ],
    "bcom" => [
        "title" => "B.Com",
        "duration" => "3 years",
        "streams" => ["Accounting", "Finance", "Taxation"],
    ],
    "btech" => [
        "title" => "B.Tech",
        "duration" => "4 years",
        "streams" => ["Computer Engineering", "Mechanical", "Civil", "Electronics"],
    ],
    "mca" => [
        "title" => "MCA",
        "duration" => "2 years",
        "streams" => ["Application Development", "Cloud Systems", "AI Foundations"],
    ],
    "msc" => [
        "title" => "M.Sc",
        "duration" => "2 years",
        "streams" => ["Computer Science", "Mathematics", "Physics"],
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses | <?php echo h(app_name()); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="site-header-inner">
            <a class="brand-mark" href="index.php"><?php echo h(app_name()); ?></a>
            <nav class="site-nav">
                <a href="index.php">Home</a>
                <a href="about.php">About</a>
                <a class="active" href="courses.php">Courses</a>
                <a href="contact.php">Contact</a>
                <a class="nav-cta" href="<?php echo h($portal["href"]); ?>"><?php echo h($portal["label"]); ?></a>
            </nav>
        </div>
    </header>

    <main class="page-shell">
        <section class="page-hero">
            <p class="eyebrow">Academic programmes</p>
            <h1>Browse the programmes offered by the college.</h1>
            <p>Expand a course to view focus areas and related streams.</p>
        </section>

        <section class="course-grid">
            <?php foreach ($courses as $courseId => $course): ?>
                <article class="course-card">
                    <p class="eyebrow"><?php echo h($course["duration"]); ?></p>
                    <h3><?php echo h($course["title"]); ?></h3>
                    <p class="muted-text">Click below to view stream options.</p>
                    <button
                        class="primary-button compact course-stream-toggle"
                        type="button"
                        data-stream-toggle
                        data-stream-target="streams-<?php echo h($courseId); ?>"
                        aria-controls="streams-<?php echo h($courseId); ?>"
                        aria-expanded="false"
                    >
                        View streams
                    </button>

                    <div id="streams-<?php echo h($courseId); ?>" class="panel hidden course-stream-panel">
                        <div class="metric-list">
                            <?php foreach ($course["streams"] as $stream): ?>
                                <div class="metric-row">
                                    <span><?php echo h($stream); ?></span>
                                    <strong><?php echo h($course["title"]); ?></strong>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    </main>

    <?php include __DIR__ . "/includes/site_footer.php"; ?>

    <script src="js/script.js"></script>
</body>
</html>
