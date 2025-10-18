<?php
include("db.php");

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["status" => "error", "message" => "No data received."]);
    exit;
}

$title = trim($data["title"]);
$content = trim($data["content"]);
$posted_by = trim($data["posted_by"]);
$category = isset($data["category"]) ? trim($data["category"]) : "general";

if (empty($title) || empty($content) || empty($posted_by)) {
    echo json_encode(["status" => "error", "message" => "All fields are required."]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO announcements (title, content, posted_by) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $title, $content, $posted_by);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Announcement added successfully!"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to add announcement."]);
}

$stmt->close();
$conn->close();
?>
