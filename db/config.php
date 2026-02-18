<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$conn = new mysqli("localhost", "root", "", "scms_db");

if ($conn->connect_error) {
    die("Database connection failed");
}






$student_id = $_SESSION['student']['id'];

// Total classes
$total_query = mysqli_query($conn,
"SELECT COUNT(*) as total FROM attendance WHERE student_id='$student_id'");

$total = mysqli_fetch_assoc($total_query)['total'];

// Present classes
$present_query = mysqli_query($conn,
"SELECT COUNT(*) as present FROM attendance 
 WHERE student_id='$student_id' AND status='Present'");

$present = mysqli_fetch_assoc($present_query)['present'];

$percentage = 0;

if($total > 0){
    $percentage = ($present / $total) * 100;
}

?>
