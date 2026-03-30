<?php

require_once __DIR__ . "/includes/app.php";

$portal = portal_link();
$notices = dashboard_notices();
$totalStudents = (int) ($conn->query("SELECT COUNT(*) AS total FROM students")->fetch_assoc()["total"] ?? 0);
$totalCourses = (int) ($conn->query("SELECT COUNT(DISTINCT course) AS total FROM students")->fetch_assoc()["total"] ?? 0);
$attendanceEntries = (int) ($conn->query("SELECT COUNT(*) AS total FROM attendance")->fetch_assoc()["total"] ?? 0);
$heroCourses = [
    ["name" => "BCA", "duration" => "3 years", "summary" => "Application development, programming, and software fundamentals."],
    ["name" => "B.Sc", "duration" => "3 years", "summary" => "Core science and analytical learning across major specializations."],
    ["name" => "B.Com", "duration" => "3 years", "summary" => "Commerce, finance, and business operations with practical insight."],
    ["name" => "B.Tech", "duration" => "4 years", "summary" => "Engineering-focused curriculum with technical and project-based learning."],
    ["name" => "MCA", "duration" => "2 years", "summary" => "Advanced computing, modern applications, and enterprise systems."],
    ["name" => "M.Sc", "duration" => "2 years", "summary" => "Postgraduate specialization with deeper academic and research focus."],
];
$heroFeaturedCourses = array_slice($heroCourses, 0, 4);
$heroSignals = [
    ["label" => "Role-based access", "value" => "Student and admin portals"],
    ["label" => "Attendance flow", "value" => "Daily updates and tracking"],
    ["label" => "Account recovery", "value" => "Secure password reset"],
    ["label" => "Campus services", "value" => "Library, lab, and sports"],
];
$supportSpaces = [
    [
        "title" => "Library",
        "summary" => "Browse reading resources, quiet study corners, and curriculum-aligned reference books.",
        "href" => "library.php",
        "image" => "images/campus4.jpg",
        "alt" => "Library books and shelves",
        "tag" => "Reading hub",
    ],
    [
        "title" => "Computer Lab",
        "summary" => "Access digital learning systems, practical sessions, and project-ready computing facilities.",
        "href" => "lab.php",
        "image" => "images/campus3.jpg",
        "alt" => "Computer lab with desktop systems",
        "tag" => "Tech access",
    ],
    [
        "title" => "Sports Ground",
        "summary" => "Follow practice sessions, inter-college events, and open ground activities across the campus.",
        "href" => "sports.php",
        "image" => "images/SportsGround.jpg",
        "alt" => "College sports ground and running track",
        "tag" => "Active campus",
    ],
    [
        "title" => "Classrooms",
        "summary" => "Well-organized teaching spaces support daily lectures, presentations, and collaborative learning.",
        "href" => "about.php",
        "image" => "images/campus2.jpg",
        "alt" => "Classroom with desks and board",
        "tag" => "Learning spaces",
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h(app_name()); ?> | Smart College Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="site-header-inner">
            <a class="brand-mark" href="index.php"><?php echo h(app_name()); ?></a>
            <nav class="site-nav">
                <a class="active" href="index.php">Home</a>
                <a href="about.php">About</a>
                <a href="courses.php">Courses</a>
                <a href="contact.php">Contact</a>
                <a class="nav-cta" href="<?php echo h($portal["href"]); ?>"><?php echo h($portal["label"]); ?></a>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="section hero-grid">
                <div class="hero-copy">
                    <p class="eyebrow">Smart college platform</p>
                    <div class="hero-chip-list">
                        <span class="hero-chip">Admissions 2026-27</span>
                        <span class="hero-chip">Student-first portal</span>
                        <span class="hero-chip">Connected campus tools</span>
                    </div>
                    <h1>NexGen College</h1>
                  
                  
                    <div class="hero-actions">
                        <a class="primary-button" href="<?php echo h($portal["href"]); ?>"><?php echo h($portal["label"]); ?></a>
                        <a class="ghost-link" href="courses.php">Explore courses</a>
                        <a class="ghost-link" href="contact.php">Admissions help</a>
                    </div>
                    <div class="hero-stat-strip">
                       
                        
                       
                    </div>

                    <div class="hero-program-row">
                        <span class="hero-program-label">Popular programmes</span>
                        <div class="hero-program-tags">
                            <?php foreach ($heroFeaturedCourses as $course): ?>
                                <span class="hero-program-tag"><?php echo h($course["name"]); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

            
            </div>
        </section>

        <section class="section workflow-section">
            <div class="section-heading">
                <p class="eyebrow">Easy campus workflow</p>
                <h2>Built for easy campus work</h2>
            </div>

            <article class="workflow-simple-panel">
                <div class="workflow-card-list">
                    <article class="course-card workflow-item-card">
                        <h3>Admissions</h3>
                        <p>Smooth, Fast, And Fully Streamlined.</p>
                    </article>

                    <article class="course-card workflow-item-card">
                        <h3>Centralized Access</h3>
                        <p>One Platform For Everything.</p>
                    </article>

                    <article class="course-card workflow-item-card">
                        <h3>Secure login</h3>
                        <p>Reliable and secure authentication system.</p>
                    </article>

                    <article class="course-card workflow-item-card">
                        <h3>Dashboard</h3>
                        <p>One simple space for daily tasks.</p>
                    </article>
                </div>
            </article>
        </section>

        <section class="section">
            <div class="section-heading">
                <p class="eyebrow">Courses offered</p>
                <h1>Explore undergraduate and postgraduate programmes</h1>
            </div>

            <div class="course-grid">
                <?php foreach ($heroCourses as $course): ?>
                    <a class="course-card" href="courses.php">
                        <p class="eyebrow"><?php echo h($course["duration"]); ?></p>
                        <h3><?php echo h($course["name"]); ?></h3>
                        <p><?php echo h($course["summary"]); ?></p>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section">
            <div class="split-layout">
                <div class="surface-image">
                    <img src="images/college_photo.jpg" alt="Campus building">
                </div>

                <article class="panel">
                    <p class="eyebrow">About the campus</p>
                    <h2>Good teaching with simple digital support</h2>
                    <p class="muted-text">
                        The college supports students and staff with a simple system for study, attendance, and daily
                        work.
                    </p>
                    <div class="metric-list">
                        <div class="metric-row">
                            <span>Years of service</span>
                            <strong>15+</strong>
                        </div>
                        <div class="metric-row">
                            <span>Teachers</span>
                            <strong>50+</strong>
                        </div>
                        <div class="metric-row">
                            <span>Students</span>
                            <strong>3000+</strong>
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <section class="section" id="campus">
            <div class="section-heading">
                <p class="eyebrow">Campus resources</p>
                <h2>Explore student support spaces</h2>
            </div>

            <div class="resource-grid resource-grid--spaces">
                <?php foreach ($supportSpaces as $space): ?>
                    <a class="resource-card support-space-card" href="<?php echo h($space["href"]); ?>">
                        <div class="support-space-media">
                            <img src="<?php echo h($space["image"]); ?>" alt="<?php echo h($space["alt"]); ?>" loading="lazy">
                        </div>
                        <div class="support-space-body">
                            <span class="support-space-tag"><?php echo h($space["tag"]); ?></span>
                            <h3><?php echo h($space["title"]); ?></h3>
                            <p><?php echo h($space["summary"]); ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section">
            <div class="section-heading">
                <p class="eyebrow">Academic updates</p>
                <h2>Latest notices</h2>
            </div>

            <div class="notice-list">
                <?php foreach ($notices as $notice): ?>
                    <article class="notice-item">
                        <div>
                            <h3><?php echo h($notice["title"]); ?></h3>
                            <p><?php echo h(format_display_date($notice["date"])); ?></p>
                        </div>
                        <span class="status-pill info"><?php echo h($notice["status"]); ?></span>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <?php include __DIR__ . "/includes/site_footer.php"; ?>
</body>
</html>
