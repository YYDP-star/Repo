<?php
$host = "localhost";
$user = "netstrixuser";   // MySQL user you created
$pass = "mypassword";     // password
$db   = "netstrix";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set UTF-8 encoding
$conn->set_charset("utf8mb4");
?>
