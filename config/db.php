<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "nds_db";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Optional (for encoding issues)
$conn->set_charset("utf8");

?>