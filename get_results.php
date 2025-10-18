<?php
include("db.php");
session_start();

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

if (!isset($_SESSION["user_id"])) {
  echo json_encode(["status" => "error", "message" => "User not logged in"]);
  exit;
}

$student_id = $_SESSION["user_id"];

$stmt = $conn->prepare("SELECT course_code, course_title, score, grade, semester, session_year 
                        FROM results WHERE student_id = ? ORDER BY semester, course_code");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

$results = [];
while ($row = $result->fetch_assoc()) {
  $results[] = $row;
}

if (count($results) > 0) {
  echo json_encode(["status" => "success", "data" => $results]);
} else {
  echo json_encode(["status" => "empty", "message" => "No results found."]);
}

$stmt->close();
$conn->close();
?>
