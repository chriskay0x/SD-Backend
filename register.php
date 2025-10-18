<?php
// register.php — handles student signup

include("db.php"); // connect to database

// Allow CORS and specify JSON response
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json");

// Get form data sent via JavaScript (JSON)
$data = json_decode(file_get_contents("php://input"), true);

// Check if data is empty
if (!$data) {
    echo json_encode(["status" => "error", "message" => "No data received."]);
    exit;
}

// Extract user input
$name = trim($data["name"]);
$email = trim($data["email"]);
$password = trim($data["password"]);

// Validate fields
if (empty($name) || empty($email) || empty($password)) {
    echo json_encode(["status" => "error", "message" => "All fields are required."]);
    exit;
}

// Check if email already exists
$check = $conn->prepare("SELECT * FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "Email already exists."]);
    exit;
}

// Hash password before saving
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert new user into database
$stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $hashedPassword);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "User registered successfully!"]);
} else {
    echo json_encode(["status" => "error", "message" => "Registration failed. Try again."]);
}

$stmt->close();
$conn->close();
?>
