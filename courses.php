<!DOCTYPE html>
<html>
<head>
<title>Courses | Smart College</title>
<link rel="stylesheet" href="css/style.css">
</head>


<header class="navbar">
  <div class="logo">Smart College</div>
  <nav>
    <a href="index.php">Home</a>
    <a href="about.php">About</a>
    <a href="courses.php">Courses</a>
    <a href="contact.php">Contact</a>
    <a href="login.php" class="login-btn">Login</a>
  </nav>
</header>




<section class="features courses-section">






<!-- BSC -->
<div class="course-card" onclick="toggleStreams('bscStreams')">
    <h3>B.Sc</h3>
    <p>3 Years</p>
</div>

<div id="bscStreams" class="streams">
    <div class="stream-card">BSc Computer Science</div>
    <div class="stream-card">BSc Chemistry</div>
    <div class="stream-card">BSc Physics</div>
    <div class="stream-card">BSc Mathematics</div>
    <div class="stream-card">BSc Biology</div>
</div>



  
<!-- B TECH -->
<div class="course-card" onclick="toggleStreams('btechStreams')">
    <h3>B.Tech</h3>
    <p>4 Years</p>
</div>

<div id="btechStreams" class="streams" style="display:none;">

    <div class="stream-card">Computer Engineering</div>
    <div class="stream-card">Mechanical Engineering</div>
    <div class="stream-card">Civil Engineering</div>
    <div class="stream-card">Electrical Engineering</div>
    <div class="stream-card">Electronics Engineering</div>

</div>


  
 <!-- MSC -->
<div class="course-card" onclick="toggleStreams('mscStreams')">
    <h3>M.Sc</h3>
    <p>2 Years</p>
</div>

<div id="mscStreams" class="streams" style="display:none;">

    <div class="stream-card">MSc Computer Science</div>
    <div class="stream-card">MSc Mathematics</div>
    <div class="stream-card">MSc Physics</div>
    <div class="stream-card">MSc Chemistry</div>
    <div class="stream-card">MSc Biology</div>

</div>


<!-- BCOM -->
<div class="course-card" onclick="toggleStreams('bcomStreams')">
    <h3>B.Com</h3>
    <p>3 Years</p>
</div>

<div id="bcomStreams" class="streams" style="display:none;">

    <div class="stream-card">B.Com General</div>
    <div class="stream-card">B.Com Accounting & Finance</div>
    <div class="stream-card">B.Com Banking & Insurance</div>
    <div class="stream-card">B.Com Financial Markets</div>
    <div class="stream-card">B.Com Taxation</div>

</div>


</section>



<footer>© 2026 Smart College</footer>



<script src="js/script.js"></script>


</body>
</html>
