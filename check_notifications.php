<?php
include 'config.php';

$result = $conn->query("
    SELECT id, category, description, created_at 
    FROM incidents 
    WHERE seen = 0 
    ORDER BY id DESC
");

$notifications = [];

while($row = $result->fetch_assoc()){
    $notifications[] = $row;
}

echo json_encode([
    "count" => count($notifications),
    "notifications" => $notifications
]);
?>