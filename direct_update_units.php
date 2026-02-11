<?php
require_once 'config/db_connect.php';
$conn = new mysqli('localhost', 'root', '', 'ccc_curriculum_evaluation');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

echo "=== DIRECT UPDATE OF UNITS ===\n\n";

// Update CS 101 directly
echo "1. Updating CS 101 (ID: 350):\n";
$updateSql = "UPDATE irregular_db SET total_units = 3.0 WHERE id = 350";
$result = $conn->query($updateSql);
if ($result) {
    echo "✅ Update successful. Affected rows: " . $conn->affected_rows . "\n";
} else {
    echo "❌ Update failed: " . $conn->error . "\n";
}

// Update IT 101 directly
echo "\n2. Updating IT 101 (ID: 352):\n";
$updateSql2 = "UPDATE irregular_db SET total_units = 3.0 WHERE id = 352";
$result2 = $conn->query($updateSql2);
if ($result2) {
    echo "✅ Update successful. Affected rows: " . $conn->affected_rows . "\n";
} else {
    echo "❌ Update failed: " . $conn->error . "\n";
}

// Also update all similar courses
echo "\n3. Updating all courses with incorrect total_units (where LEC+LAB != TOTAL):\n";
$updateSql3 = "UPDATE irregular_db SET total_units = 3.0 
               WHERE course_code IN ('CS 101', 'IT 101') 
               AND lec_units = 2.0 
               AND lab_units = 3.0 
               AND total_units = 5.0";
$result3 = $conn->query($updateSql3);
if ($result3) {
    echo "✅ Bulk update successful. Affected rows: " . $conn->affected_rows . "\n";
} else {
    echo "❌ Bulk update failed: " . $conn->error . "\n";
}

// Verification
echo "\n4. Verification:\n";
$verifySql = "SELECT id, course_code, lec_units, lab_units, total_units FROM irregular_db WHERE course_code IN ('CS 101', 'IT 101')";
$verifyResult = $conn->query($verifySql);
while ($row = $verifyResult->fetch_assoc()) {
    echo "- ID: {$row['id']}, {$row['course_code']}: LEC={$row['lec_units']}, LAB={$row['lab_units']}, TOTAL={$row['total_units']}\n";
}

$conn->close();
echo "\n=== UPDATE COMPLETE ===\n";
?>
