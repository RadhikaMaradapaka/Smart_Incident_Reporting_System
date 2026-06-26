<?php
session_start();
include 'config.php';

/* Login Check */
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

/* Admin Role Check */
if($_SESSION['role'] != 'admin'){
    echo "Access Denied!";
    exit();
}

/* Validate ID */
if(isset($_GET['id']) && is_numeric($_GET['id'])){

    $id = (int) $_GET['id'];

    /* Get image safely */
    $stmt = $conn->prepare("SELECT image FROM incidents WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $row = $result->fetch_assoc();
        $image = $row['image'];

        /* Delete image file */
        if(!empty($image) && file_exists("uploads/" . $image)){
            unlink("uploads/" . $image);
        }

        $stmt->close();

        /* Delete record safely */
        $deleteStmt = $conn->prepare("DELETE FROM incidents WHERE id = ?");
        $deleteStmt->bind_param("i", $id);
        $deleteStmt->execute();
        $deleteStmt->close();
    }
}

header("Location: admin_dashboard.php");
exit();
?>
