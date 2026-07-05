<?php
// ============================================
// Database Connection Config
// ============================================

$host = "localhost";
$db_user = "root";       // XAMPP default username
$db_pass = "";           // XAMPP default password (empty)
$db_name = "student_assignment_system";

// Create connection
$conn = new mysqli($host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// Start session (needed for login system across all pages)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
