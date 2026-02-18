<?php
include "db/config.php";

$result = mysqli_query($conn, "SELECT * FROM students");
?>

<h2>Mark Attendance</h2>

<form method="POST" action="">
<table border="1" cellpadding="10">
<tr>
    <th>Name</th>
    <th>Present</th>
    <th>Absent</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?php echo $row['name']; ?></td>

    <td>
        <input type="radio" name="attendance[<?php echo $row['id']; ?>]" value="Present" required>
    </td>

    <td>
        <input type="radio" name="attendance[<?php echo $row['id']; ?>]" value="Absent">
    </td>
</tr>

<?php } ?>
</table>

<br>
<button name="save">Save Attendance</button>
</form>

<?php

if(isset($_POST['save'])){

    $date = date("Y-m-d");

    foreach($_POST['attendance'] as $student_id => $status){

        mysqli_query($conn,
        "INSERT INTO attendance(student_id,status,date)
         VALUES('$student_id','$status','$date')");
    }

    echo "Attendance Saved!";
}
?>
