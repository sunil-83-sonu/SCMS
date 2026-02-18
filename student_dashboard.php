<?php
session_start();

if(!isset($_SESSION['student'])){
    header("Location: auth/login.php");
    exit();
}
?>


<?php

include "db/config.php";

// Attendance code START

$student_id = $_SESSION['student']['id'];

$total_query = mysqli_query($conn,
"SELECT COUNT(*) as total FROM attendance WHERE student_id='$student_id'");

$total = mysqli_fetch_assoc($total_query)['total'];

$present_query = mysqli_query($conn,
"SELECT COUNT(*) as present FROM attendance 
WHERE student_id='$student_id' AND status='Present'");

$present = mysqli_fetch_assoc($present_query)['present'];

$percentage = 0;

if($total > 0){
    $percentage = ($present / $total) * 100;
}

// Attendance code END
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="css/student_dashboard.css">

    <button onclick="toggleDark()">🌙</button>

</head>
<body>

<div class="dashboard">

    <!-- Sidebar -->
    <aside class="sidebar">
        <h2>🎓 Student</h2>

        <ul>
            <li class="menu" data-page="dashboard"
                onclick="location.href='student_dashboard.php'">
                Dashboard
            </li>

            <li class="menu" data-page="profile"
                onclick="location.href='student_profile.php'">
                My Profile
            </li>

           
           
        </ul>

            <li onclick="location.href='auth/logout.php'">
                Logout
            </li>

    </aside>

    <!-- Main Content -->
    <main class="main">

        <!-- Topbar -->
        <header class="topbar">
            <h1>Welcome, <?php echo $_SESSION['student']['name']; ?> 👋</h1>

        </header>

        <!-- Cards -->
        <section class="cards">
            <div class="card">📚 Course<br><span>B.Sc CS</span></div>
            <div class="card">💰 Fees<br><span>Paid</span></div>
        

        <h3>Your Attendance</h3>

            <p>Total Classes: <?php echo $total; ?></p>
            <p>Present: <?php echo $present; ?></p>
            <p>Attendance %: <?php echo round($percentage); ?>%</p>

        </section>

        <!-- Table -->
        <section class="table-section">
            <h2>Subjects</h2>
            <table>
                <tr>
                    <th>Subject</th>
                    <th>Faculty</th>
                    <th>Status</th>
                </tr>
                <tr>
                    <td>Data Science</td>
                    <td>Dr. Sharma</td>
                    <td>Ongoing</td>
                </tr>
                <tr>
                    <td>Mathematics</td>
                    <td>Prof. Singh</td>
                    <td>Completed</td>
                </tr>
                <tr>
                    <td>Artificial Intelligence</td>
                    <td>Dr. Verma</td>
                    <td>Ongoing</td>
                </tr>
                <tr>
                    <td>DataBase Management System</td>
                    <td>Prof. Gupta</td>
                    <td>Completed</td>
                </tr>
            </table>
        </section>

    </main>
</div>

<a href="student_profile.php">
    <button>My Profile</button>
</a>


<script src="js/student.js"></script>

</body>
</html>
