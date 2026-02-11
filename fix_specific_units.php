<?php
require_once 'config/db_connect.php';
$conn = new mysqli('localhost', 'root', '', 'ccc_curriculum_evaluation');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

echo "=== FIXING SPECIFIC UNIT DISCREPANCIES ===\n\n";

// Fix CS 101
echo "1. Fixing CS 101:\n";
$currSql = "SELECT lec_units, lab_units, total_units FROM curriculum WHERE course_code = 'CS 101' LIMIT 1";
$currStmt = $conn->prepare($currSql);
$currStmt->execute();
$currResult = $currStmt->get_result();
$currData = $currResult->fetch_assoc();

echo "Curriculum values: LEC={$currData['lec_units']}, LAB={$currData['lab_units']}, TOTAL={$currData['total_units']}\n";

$updateSql = "UPDATE irregular_db SET lec_units = ?, lab_units = ?, total_units = ? WHERE course_code = 'CS 101'";
$updateStmt = $conn->prepare($updateSql);
$updateStmt->bind_param('ddd', $currData['lec_units'], $currData['lab_units'], $currData['total_units']);

if ($updateStmt->execute()) {
    $affectedRows = $updateStmt->affected_rows;
    echo "✅ Updated {$affectedRows} record(s) for CS 101\n";
} else {
    echo "❌ Error updating CS 101: " . $updateStmt->error . "\n";
}
$updateStmt->close();
$currStmt->close();

// Fix IT 101
echo "\n2. Fixing IT 101:\n";
$currSql2 = "SELECT lec_units, lab_units, total_units FROM curriculum WHERE course_code = 'IT 101' LIMIT 1";
$currStmt2 = $conn->prepare($currSql2);
$currStmt2->execute();
$currResult2 = $currStmt2->get_result();
$currData2 = $currResult2->fetch_assoc();

echo "Curriculum values: LEC={$currData2['lec_units']}, LAB={$currData2['lab_units']}, TOTAL={$currData2['total_units']}\n";

$updateSql2 = "UPDATE irregular_db SET lec_units = ?, lab_units = ?, total_units = ? WHERE course_code = 'IT 101'";
$updateStmt2 = $conn->prepare($updateSql2);
$updateStmt2->bind_param('ddd', $currData2['lec_units'], $currData2['lab_units'], $currData2['total_units']);

if ($updateStmt2->execute()) {
    $affectedRows2 = $updateStmt2->affected_rows;
    echo "✅ Updated {$affectedRows2} record(s) for IT 101\n";
} else {
    echo "❌ Error updating IT 101: " . $updateStmt2->error . "\n";
}
$updateStmt2->close();
$currStmt2->close();

// Verification
echo "\n3. Verification:\n";
$verifySql = "SELECT course_code, lec_units, lab_units, total_units FROM irregular_db WHERE course_code IN ('CS 101', 'IT 101')";
$verifyResult = $conn->query($verifySql);
while ($row = $verifyResult->fetch_assoc()) {
    echo "- {$row['course_code']}: LEC={$row['lec_units']}, LAB={$row['lab_units']}, TOTAL={$row['total_units']}\n";
}

$conn->close();
echo "\n=== FIX COMPLETE ===\n";
?>
