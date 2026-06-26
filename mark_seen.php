<?php
include 'config.php';

$conn->query("UPDATE incidents SET seen = 1 WHERE seen = 0");
?>