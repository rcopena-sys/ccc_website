<?php
require_once 'db_connect.php';

echo "=== Checking Status Column ===\n";
echo "First 5 users:\n";

$result = $conn->query("SELECT id, email, status FROM signin_db LIMIT 5");
if ($result) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row['id'] . ", Email: " . $row['email'] . ", Status: [" . $row['status'] . "]\n";
    }
} else {
    echo "Query error: " . $conn->error . "\n";
}

echo "\nAll unique status values:\n";
$unique = $conn->query("SELECT DISTINCT status FROM signin_db");
if ($unique) {
    while($row = $unique->fetch_assoc()) {
        echo "- [" . $row['status'] . "]\n";
    }
}
?>
