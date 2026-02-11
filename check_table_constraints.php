<?php
require_once 'config/db_connect.php';
$conn = new mysqli('localhost', 'root', '', 'ccc_curriculum_evaluation');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

echo "=== CHECKING TABLE CONSTRAINTS ===\n\n";

echo "1. Table structure for irregular_db:\n";
$result = $conn->query("DESCRIBE irregular_db");
while ($row = $result->fetch_assoc()) {
    echo "- {$row['Field']}: {$row['Type']} {$row['Null']} {$row['Key']} {$row['Default']} {$row['Extra']}\n";
}

echo "\n2. Checking for triggers:\n";
$result = $conn->query("SHOW TRIGGERS LIKE 'irregular_db'");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "- Trigger: {$row['Trigger']} - {$row['Timing']} {$row['Event']} on {$row['Table']}\n";
        echo "  Statement: {$row['Statement']}\n\n";
    }
} else {
    echo "No triggers found on irregular_db.\n";
}

echo "\n3. Testing a simple update with debug:\n";
// Try to update with more specific conditions
$updateSql = "UPDATE irregular_db SET total_units = 3.0 WHERE id = 350";
echo "SQL: $updateSql\n";
$result = $conn->query($updateSql);
if ($result) {
    echo "✅ Update successful. Affected rows: " . $conn->affected_rows . "\n";
} else {
    echo "❌ Update failed: " . $conn->error . "\n";
}

echo "\n4. Current state of the record:\n";
$selectSql = "SELECT id, course_code, total_units FROM irregular_db WHERE id = 350";
$result = $conn->query($selectSql);
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "ID: {$row['id']}, Course: {$row['course_code']}, Total Units: {$row['total_units']}\n";
}

$conn->close();
?>
