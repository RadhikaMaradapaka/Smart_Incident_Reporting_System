<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM incidents WHERE user_id='$user_id'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Reports</title>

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

.container {
    background: white;
    padding: 30px;
    border-radius: 10px;
    width: 90%;
    max-width: 900px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
}

h2 {
    text-align: center;
    margin-bottom: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #4CAF50;
    color: white;
    padding: 10px;
}

td {
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

tr:hover {
    background-color: #f5f5f5;
}

.back-btn {
    display: block;
    text-align: center;
    margin-top: 15px;
    text-decoration: none;
    color: #007bff;
}
</style>
</head>
<body>

<div class="container">
<h2>My Reports</h2>
<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Category</th>
    <th>Description</th>
    <th>Location</th>
    <th>Image</th>
    <th>Status</th>
    <th>Admin Comment</th>
    <th>Date</th>
</tr>

<?php
while($row = $result->fetch_assoc()) {
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['category']; ?></td>
    <td><?php echo $row['description']; ?></td>
    <td>
<?php if(!empty($row['latitude']) && !empty($row['longitude'])) { ?>
    <a href="https://www.google.com/maps?q=<?php echo $row['latitude']; ?>,<?php echo $row['longitude']; ?>" 
       target="_blank"
       style="color:#007bff; font-weight:bold;">
       View Location
    </a>
<?php } else { echo "No Location"; } ?>
</td>

    <td>
        <img src="uploads/<?php echo $row['image']; ?>" width="100">
    </td>
    <td><?php echo $row['status']; ?></td>
    <td>
    <?php 
        if(!empty($row['admin_comment'])){
            echo $row['admin_comment'];
        } else {
            echo "No update yet";
        }
    ?>
</td>
    <td><?php echo $row['created_at']; ?></td>
</tr>
<?php
}
?>

</table>

<br>
<a href="dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
