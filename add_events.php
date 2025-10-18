<?php
include("db.php");
session_start();

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
    exit;
}

// Verify if the user is logged in
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

// Get data
$data = json_decode(file_get_contents("php://input"), true);

$title = trim($data["title"] ?? "");
$event_date = trim($data["event_date"] ?? "");
$location = trim($data["location"] ?? "");
$description = trim($data["description"] ?? "");
$category = trim($data["category"] ?? "");
$created_by = $_SESSION["user_name"];

if (empty($title) || empty($event_date) || empty($location) || empty($description)) {
    echo json_encode(["status" => "error", "message" => "All fields are required"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO events (title, event_date, location, description, category, created_by) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $title, $event_date, $location, $description, $category, $created_by);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Event added successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to add event"]);
}

$stmt->close();
$conn->close();
?>
