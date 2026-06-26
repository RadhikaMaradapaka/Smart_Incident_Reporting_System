<?php
session_start();

// User protection
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'user'){
    header("Location: login.php");
    exit();
}
?>
