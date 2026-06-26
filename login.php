<?php
session_start();
include 'config.php';

if(isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        if(password_verify($password, $row['password'])) {

            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = $row['role'];

            if($row['role'] == 'admin'){
                header("Location: admin_dashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            exit();

        } else {
            echo "Incorrect Password!";
        }

    } else {
        echo "User Not Found!";
    }

    $stmt->close();
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, #4facfe, #00f2fe);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.login-box {
    background: white;
    padding: 40px;
    border-radius: 15px;
    width: 320px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    text-align: center;
}

input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 8px;
    border: 1px solid #ccc;
}

button {
    width: 100%;
    padding: 10px;
    background: #4facfe;
    border: none;
    color: white;
    font-weight: bold;
    border-radius: 8px;
    cursor: pointer;
}

button:hover {
    background: #00c6ff;
}
</style>

</head>

<body>

<div class="login-box">
    <h2>Smart Incident Login</h2>

    <form method="POST">
        <input type="email" name="email" placeholder="Enter Email" required>

        <div style="position:relative;">
    <input type="password" name="password" id="password" placeholder="Enter Password" required style="padding-right:10px;">

    <span onclick="togglePassword()" 
          style="position:absolute; right:20px; top:50%; transform:translateY(-50%); cursor:pointer;">
        👁
    </span>
</div>


        <button type="submit" name="login">Login</button>
        <p><a href="forgot_password.php">Forgot Password?</a></p>

    </form>

    <p>Don't have an account? <a href="register.php">Register</a></p>
</div>
<script>
function togglePassword() {
    var passwordField = document.getElementById("password");

    if (passwordField.type === "password") {
        passwordField.type = "text";
    } else {
        passwordField.type = "password";
    }
}
</script>

</body>
</html>
