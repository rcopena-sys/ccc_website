<?php
require_once 'config/db_connect.php';
$conn = new mysqli('localhost', 'root', '', 'ccc_curriculum_evaluation');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

echo "=== SIMPLE DIRECT FIX ===\n\n";

// Direct SQL update for CS 101
echo "1. Fixing CS 101:\n";
$update1 = "UPDATE irregular_db SET total_units = 3.0 WHERE course_code = 'CS 101' AND total_units = 5.0";
$result1 = $conn->query($update1);
if ($result1) {
    echo "✅ CS 101 updated. Affected rows: " . $conn->affected_rows . "\n";
} else {
    echo "❌ CS 101 update failed: " . $conn->error . "\n";
}

// Direct SQL update for IT 101
echo "\n2. Fixing IT 101:\n";
$update2 = "UPDATE irregular_db SET total_units = 3.0 WHERE course_code = 'IT 101' AND total_units = 5.0";
$result2 = $conn->query($update2);
if ($result2) {
    echo "✅ IT 101 updated. Affected rows: " . $conn->affected_rows . "\n";
} else {
    echo "❌ IT 101 update failed: " . $conn->error . "\n";
}

// Verification
echo "\n3. Verification:\n";
$verify = "SELECT course_code, lec_units, lab_units, total_units FROM irregular_db WHERE course_code IN ('CS 101', 'IT 101')";
$verifyResult = $conn->query($verify);
while ($row = $verifyResult->fetch_assoc()) {
    echo "- {$row['course_code']}: LEC={$row['lec_units']}, LAB={$row['lab_units']}, TOTAL={$row['total_units']}\n";
}

$conn->close();
echo "\n=== FIX COMPLETE ===\n";
?>
