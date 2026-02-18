<?php
session_start();
require_once "../db/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") 

  $role = $_POST['role'];
  $email = $_POST['email'];
  $password = $_POST['password'];

  // ================= ADMIN LOGIN =================
  if ($role === "admin") {

    $sql = "SELECT * FROM admins WHERE email=? AND password=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
      $_SESSION['admin'] = $email;
      header("Location: ../dashboard.php");
      exit();
    } else {
      echo "Admin login failed";
      exit();
    }
  }

  // ================= STUDENT LOGIN =================
  




$email = $_POST['email'];
$password = $_POST['password']; // ignore ho raha hai

$sql = "SELECT * FROM students WHERE email='$email'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 1){

    $row = mysqli_fetch_assoc($result);

    session_start();
    $_SESSION['student'] = $row;

    header("Location: ../student_dashboard.php");
    exit();

}else{

    echo "Student login failed";

    echo $email;
    exit();

    

}
?>


