<?php
include 'config.php';

if(isset($_POST['reset'])) {
    $email = $_POST['email'];
    $new_password = $_POST['new_password'];

    $update = "UPDATE users SET password='$new_password' WHERE email='$email'";
    $result = $conn->query($update);

    if($conn->affected_rows > 0){
        echo "<script>alert('Password Updated Successfully'); window.location='login.php';</script>";
    } else {
        echo "Email not found!";
    }
}
?>

<h2>Reset Password</h2>

<form method="POST">
    <input type="email" name="email" placeholder="Enter your registered email" required><br><br>
    <input type="password" name="new_password" placeholder="Enter new password" required><br><br>
    <button type="submit" name="reset">Reset Password</button>
</form>
