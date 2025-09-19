<?php
// db.php - Database connection file

$host = "localhost";     // Database host (usually "localhost")
$user = "root";          // Database username (default in XAMPP/WAMP is "root")
$pass = "";              // Database password (leave blank in XAMPP/WAMP by default)
$dbname = "marjhon";    // Your database name (create this in phpMyAdmin)

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Optional: set UTF-8 encoding
$conn->set_charset("utf8");

// You can now use $conn in other PHP files by including this db.php
?>
