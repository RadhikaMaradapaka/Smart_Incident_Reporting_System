<?php
include 'config.php';

$id = $_POST['id'];
$comment = $_POST['comment'];

// Update status + comment
$conn->query("UPDATE incidents 
              SET status='Resolved', admin_comment='$comment' 
              WHERE id='$id'");

header("Location: admin_dashboard.php");
exit();
?>