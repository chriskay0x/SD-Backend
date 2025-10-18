<?php
// db.php - Database connection file

$host = "localhost";     // Server
$user = "root";          // Default user in XAMPP
$pass = "";              // Default password (empty)
$dbname = "studentboard_db";  // Your database name

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
