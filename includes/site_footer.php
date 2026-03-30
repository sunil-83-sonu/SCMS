<?php

$portal = $portal ?? portal_link();
?>
<footer class="footer">
    <div class="footer-shell">
        <div class="footer-grid">
            <section class="footer-brand">
                <a class="brand-mark footer-brand-mark" href="index.php"><?php echo h(app_name()); ?></a>
                <p class="footer-note">
                    A modern college platform for admissions, attendance, student profiles, and connected campus services.
                </p>
                <div class="footer-badges">
                    <span class="footer-badge">Admissions Open</span>
                    <span class="footer-badge">Student Portal</span>
                    <span class="footer-badge">Attendance Ready</span>
                </div>
            </section>

            <section>
                <h3 class="footer-title">Explore</h3>
                <div class="footer-links">
                    <a href="index.php">Home</a>
                    <a href="about.php">About</a>
                    <a href="courses.php">Courses</a>
                    <a href="contact.php">Contact</a>
                </div>
            </section>

            <section>
                <h3 class="footer-title">Programmes</h3>
                <div class="footer-links">
                    <a href="courses.php">BCA</a>
                    <a href="courses.php">B.Sc</a>
                    <a href="courses.php">B.Com</a>
                    <a href="courses.php">B.Tech</a>
                    <a href="courses.php">MCA</a>
                    <a href="courses.php">M.Sc</a>
                </div>
            </section>

            <section>
                <h3 class="footer-title">Campus Contact</h3>
                <div class="footer-contact">
                    <p class="footer-note">Bhubaneswar, Odisha</p>
                    <p class="footer-note">+91 98765 43210</p>
                    <p class="footer-note">info@nexgencollege.edu</p>
                    <a class="footer-cta" href="<?php echo h($portal["href"]); ?>"><?php echo h($portal["label"]); ?></a>
                </div>
            </section>
        </div>

        <div class="footer-bottom">
            <p><?php echo h(app_name()); ?> © <?php echo h(date("Y")); ?>. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="library.php">Library</a>
                <a href="lab.php">Computer Lab</a>
                <a href="sports.php">Sports</a>
            </div>
        </div>
    </div>
</footer>
