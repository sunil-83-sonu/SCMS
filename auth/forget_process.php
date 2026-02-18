<?php
require_once "../db/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $new_password = $_POST['new_password'];

    // check student exists or not
    $check = "SELECT * FROM students WHERE email='$email'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) == 1) {

        // update password
        $update = "UPDATE students 
                   SET password='$new_password' 
                   WHERE email='$email'";

        if (mysqli_query($conn, $update)) {
            echo "✅ Password reset successful. <a href='login.php'>Login</a>";
        } else {
            echo "❌ Error updating password";
        }

    } else {
        echo "❌ Email not found";
    }
}
?>


