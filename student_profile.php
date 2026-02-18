<?php
session_start();


if(!isset($_SESSION['student'])){
    header("Location: login.php");
    exit();
}

$student = $_SESSION['student'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Profile</title>
<style>

body{
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg,#1e3c72,#2a5298);
    margin:0;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.profile-card{
    background:#fff;
    width:400px;
    padding:30px;
    border-radius:20px;
    box-shadow:0 20px 40px rgba(0,0,0,0.2);
    text-align:center;
}

.profile-img{
    width:100px;
    height:100px;
    background:#2a5298;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:40px;
    color:white;
    margin:auto;
}

h2{
    margin-top:15px;
}

.info{
    text-align:left;
    margin-top:20px;
}

.info p{
    margin:8px 0;
    font-size:14px;
}

.btn{
    margin-top:20px;
    padding:10px;
    width:100%;
    border:none;
    border-radius:10px;
    font-weight:bold;
    cursor:pointer;
}

.dashboard-btn{
    background:#28a745;
    color:white;
}

.edit-btn{
    background:#007bff;
    color:white;
}

</style>
</head>
<body>

<div class="profile-card">

    <div class="profile-img">🎓</div>

    <h2><?php echo $student['name']; ?></h2>
    <small><?php echo $student['email']; ?></small>

    <div class="info">
        <p><strong>Student ID:</strong> <?php echo $student['id']; ?></p>
        <p><strong>Course:</strong> B.Sc Computer Science</p>
        <p><strong>Mobile:</strong> 9876543210</p>
        <p><strong>Join Date:</strong> 2024</p>
        <p><strong>Attendance:</strong> 89%</p>
        <p><strong>Fees Status:</strong> Paid</p>
    </div>

    
    <button class="btn dashboard-btn" onclick="window.location='student_dashboard.php'">
        ← Back to Dashboard
    </button>

</div>

</body>
</html>
