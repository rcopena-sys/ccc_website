<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ccc_curriculum_evaluation"; // Your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>