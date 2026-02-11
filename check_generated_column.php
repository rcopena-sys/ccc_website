<?php
require_once 'config/db_connect.php';
$conn = new mysqli('localhost', 'root', '', 'ccc_curriculum_evaluation');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

echo "=== CHECKING GENERATED COLUMN ===\n\n";

// Get the generation expression for total_units
$sql = "SELECT generation_expression 
        FROM information_schema.columns 
        WHERE table_name = 'irregular_db' 
        AND column_name = 'total_units'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "Generation expression for total_units:\n";
    echo $row['generation_expression'] . "\n\n";
} else {
    echo "Could not find generation expression.\n\n";
}

// Show full table creation
echo "Full table structure:\n";
$result = $conn->query("SHOW CREATE TABLE irregular_db");
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo $row['Create Table'] . "\n";
}

$conn->close();
?>
