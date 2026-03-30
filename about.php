<?php

require_once __DIR__ . "/includes/app.php";

$portal = portal_link();
$highlights = [
    [
        "title" => "Student support",
        "text" => "Students get help with study planning, guidance, and online support.",
    ],
    [
        "title" => "Simple college system",
        "text" => "Attendance, records, and student details are managed in one place.",
    ],
    [
        "title" => "Practical learning",
        "text" => "The college gives importance to regular study, discipline, and practical work.",
    ],
];

$values = [
    ["label" => "Experience", "value" => "15+ years of academic service"],
    ["label" => "Faculty", "value" => "50+ experienced teachers"],
    ["label" => "Students", "value" => "3000+ students and alumni"],
    ["label" => "Daily work", "value" => "Admissions and attendance in one system"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | <?php echo h(app_name()); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="site-header-inner">
            <a class="brand-mark" href="index.php"><?php echo h(app_name()); ?></a>
            <nav class="site-nav">
                <a href="index.php">Home</a>
                <a class="active" href="about.php">About</a>
                <a href="courses.php">Courses</a>
                <a href="contact.php">Contact</a>
                <a class="nav-cta" href="<?php echo h($portal["href"]); ?>"><?php echo h($portal["label"]); ?></a>
            </nav>
        </div>
    </header>

    <main class="page-shell">
        <section class="page-hero">
            <p class="eyebrow">About the institution</p>
            <h1>A college focused on good teaching, discipline, and simple digital support.</h1>
            <p>
                <?php echo h(app_name()); ?> helps students and staff with a clear system for study, records, and daily
                college work.
            </p>
        </section>

        <section class="split-layout">
            <article class="panel">
                <p class="eyebrow">Who we are</p>
                <h2>Making college work simple and easy to manage.</h2>
                <p class="muted-text">
                    From student admission to attendance, the system helps keep college work clear and organized.
                </p>
                <p class="muted-text">
                    Staff and students can use one place for daily tasks, records, and updates.
                </p>
                <div class="metric-list">
                    <div class="metric-row">
                        <span>Teaching</span>
                        <strong>Focused and clear</strong>
                    </div>
                    <div class="metric-row">
                        <span>Student support</span>
                        <strong>Easy to access</strong>
                    </div>
                    <div class="metric-row">
                        <span>Daily system</span>
                        <strong>Simple and digital</strong>
                    </div>
                </div>
            </article>

            <article class="panel">
                <p class="eyebrow">Core strengths</p>
                <h2>What makes the college strong</h2>
                <div class="metric-list">
                    <?php foreach ($values as $value): ?>
                        <div class="metric-row">
                            <span><?php echo h($value["label"]); ?></span>
                            <strong><?php echo h($value["value"]); ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>
            </article>
        </section>

        <section class="principal-layout">
            <div class="principal-photo">
                <img src="images/principal.jpg" alt="Principal of the college">
            </div>

            <article class="panel principal-card">
                <p class="eyebrow">Principal's message</p>
                <h2>Helping students grow with proper guidance and support.</h2>
                <p class="muted-text">
                    We believe students learn better when teaching is strong and the college system is clear and
                    dependable.
                </p>
                <p class="muted-text">
                    Our aim is to build discipline, confidence, and practical knowledge so students can do well in life
                    and work.
                </p>
                <div class="principal-signoff">
                    <strong>Dr. R. K. Sharma</strong>
                    <span>Principal, <?php echo h(app_name()); ?></span>
                </div>
            </article>
        </section>

        <section class="section">
            <div class="section-heading">
                <p class="eyebrow">Institutional focus</p>
                <h2>How the college supports students</h2>
            </div>

            <div class="card-grid">
                <?php foreach ($highlights as $index => $highlight): ?>
                    <article class="info-card">
                        <span class="feature-index"><?php echo h((string) ($index + 1)); ?></span>
                        <h3><?php echo h($highlight["title"]); ?></h3>
                        <p><?php echo h($highlight["text"]); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section">
            <div class="section-heading">
                <p class="eyebrow">Campus environment</p>
                <h2>Learning spaces and student support in one campus</h2>
            </div>

            <div class="split-layout">
                <div class="surface-image">
                    <img src="images/college_photo.jpg" alt="College campus">
                </div>

                <article class="panel">
                    <p class="muted-text">
                        Students get more than classroom learning. They also use the library, computer lab, sports
                        area, and online portal.
                    </p>
                    <p class="muted-text">
                        Attendance, student details, and daily updates are kept in a simple and clear system.
                    </p>
                    <div class="metric-list">
                        <div class="metric-row">
                            <span>Library support</span>
                            <strong>Books and study material</strong>
                        </div>
                        <div class="metric-row">
                            <span>Lab access</span>
                            <strong>Regular computer practice</strong>
                        </div>
                        <div class="metric-row">
                            <span>Sports culture</span>
                            <strong>Games and student activities</strong>
                        </div>
                    </div>
                </article>
            </div>
        </section>
    </main>

    <?php include __DIR__ . "/includes/site_footer.php"; ?>
</body>
</html>
