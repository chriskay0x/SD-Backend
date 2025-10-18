<?php
include("db.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$result = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC");

$announcements = [];

while ($row = $result->fetch_assoc()) {
    $announcements[] = $row;
}

echo json_encode(["status" => "success", "data" => $announcements]);

$conn->close();
?>
