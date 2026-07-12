<?php

// Database Configuration
$host = "localhost";
$user = "root";
$password = "";
$database = "student_management";

// Create Connection
$conn = mysqli_connect($host, $user, $password, $database);

// Check Connection
if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

// Connection Successful
// echo "Connected Successfully";

?>