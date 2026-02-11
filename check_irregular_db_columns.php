<?php
require_once 'config/db_connect.php';
$conn = new mysqli('localhost', 'root', '', 'ccc_curriculum_evaluation');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$result = $conn->query('SHOW COLUMNS FROM irregular_db');
echo "irregular_db table columns:\n";
while ($row = $result->fetch_assoc()) {
    echo "- " . $row['Field'] . " (" . $row['Type'] . ")\n";
}

// Also check if there's any data in the prerequisites column
echo "\nChecking for prerequisites data:\n";
$result = $conn->query('SELECT course_code, prerequisites FROM irregular_db LIMIT 5');
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo "- " . $row['course_code'] . ": " . ($row['prerequisites'] ?? 'NULL') . "\n";
    }
}

$conn->close();
?>
