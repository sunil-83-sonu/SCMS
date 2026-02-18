<?php
session_start();
include 'db/config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: auth/login.php");
    exit();
}
?>

<h1>Welcome Admin</h1>
<p>Only Admin Can See This</p>
<a href="auth/logout.php">logout</a>
<a href="attendance.php">Mark Attendance</a>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard | Smart College</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="dash-body">

<div class="dash-wrapper">

  <!-- Sidebar -->
<aside class="sidebar"> 
  <h2>Smart College</h2>
  <a href="#dashboard" class="active">Dashboard</a>
  <a href="#students">Students</a>
  <a href="#courses">Courses</a>
  <a href="#notices">Notices</a>
  <a href="auth/logout.php">Logout</a>
</aside>


  <!-- Main -->
  <main class="dash-main" id="dashboard">
    <header class="dash-header">
      <h1>Welcome 👋</h1>
      <p>Admin Dashboard</p>
    </header>

    <section class="stats">
      <div class="stat-card">👨‍🎓<br>Students<br><b>1200+</b></div>
      <div class="stat-card">📚<br>Courses<br><b>15</b></div>
      <div class="stat-card">📢<br>Notices<br><b>8</b></div>
      <div class="stat-card">🏫<br>Departments<br><b>6</b></div>
    </section>


    <section class="table-section">
  <h2>Recent Notices</h2>

  <section class="table-section">
  <h2>Students List</h2>


  <section class="table-section" id="students">
  <section class="table-section" id="notices">
  <section class="stats" id="courses">



  <input type="text" id="studentSearch" placeholder="Search student..." class="search-box">

  <table class="dash-table" id="studentTable">
    <thead>
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Course</th>
        <th>Year</th>
        
      </tr>
    </thead>

    <?php
$query = mysqli_query($conn, "SELECT * FROM students");


$i = 1;
while($row = mysqli_fetch_assoc($query)){
?>

<tr>
   <td><?php echo $i++; ?></td>
   <td><?php echo $row['name']; ?></td>
  <td><?= $row['course']; ?></td>
<td><?= $row['year']; ?></td>

</tr>
<?php } ?>

  </table>

 
</section>


  <table class="dash-table">
    <thead>
      <tr>
        <th>#</th>
        <th>Title</th>
        <th>Date</th>
        <th>Status</th>
      </tr>
    </thead>

    <tbody>
      <tr>
        <td>1</td>
        <td>Semester Exam Notice</td>
        <td>12 Jan 2026</td>
        <td><span class="status active">Active</span></td>
      </tr>
      <tr>
        <td>2</td>
        <td>Holiday Announcement</td>
        <td>05 Jan 2026</td>
        <td>14 jan 2026</td>
        <td>21 feb 2026</td>
        <td>19 mar 2026</td>
        <td><span class="status active">Active</span></td>
      </tr>
      <tr>
        <td>3</td>
        <td>Admission Closed</td>
        <td>28 july 2026</td>
        <td><span class="status Active">Active</span></td>
      </tr>
    </tbody>
  </table>

 
</section>


<script>
  const searchInput = document.getElementById("studentSearch");
  const tableRows = document.querySelectorAll("#studentTable tbody tr");

  searchInput.addEventListener("keyup", function () {
    const value = this.value.toLowerCase();
    tableRows.forEach(row => {
      row.style.display = row.innerText.toLowerCase().includes(value)
        ? ""
        : "none";
    });
  });
</script>


  </main>

</div>

</body>
</html>
