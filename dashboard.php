<?php
session_start();

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>

    <style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #667eea, #764ba2);
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.dashboard-container {
    background: white;
    padding: 40px;
    border-radius: 12px;
    width: 400px;
    text-align: center;
    box-shadow: 0 5px 20px rgba(0,0,0,0.3);
}

h2 {
    margin-bottom: 20px;
}

.dashboard-btn {
    display: block;
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    text-decoration: none;
    background: #4CAF50;
    color: white;
    border-radius: 6px;
    transition: 0.3s;
}

.dashboard-btn:hover {
    background: #45a049;
    transform: scale(1.05);
}

.logout-btn {
    background: #f44336;
}

.logout-btn:hover {
    background: #d32f2f;
}
</style>
</head>
<body>

<div class="dashboard-container">

<h2>Welcome, <?php echo $_SESSION['name']; ?>!</h2>
    <a href="report.php" class="dashboard-btn">Report Incident</a>
    <a href="my_reports.php" class="dashboard-btn">My Reports</a>
    <a href="logout.php" class="dashboard-btn logout-btn">Logout</a>
</div>
</body>
</html>
