<?php
include("db.php");
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$sql = "SELECT id, title, event_date, location, description, category, created_by FROM events ORDER BY event_date DESC";
$result = $conn->query($sql);

$events = [];
while ($row = $result->fetch_assoc()) {
    $events[] = $row;
}

if (count($events) > 0) {
    echo json_encode(["status" => "success", "data" => $events]);
} else {
    echo json_encode(["status" => "empty", "message" => "No events found"]);
}

$conn->close();
?>
