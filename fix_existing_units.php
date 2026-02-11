<?php
require_once 'config/db_connect.php';
$conn = new mysqli('localhost', 'root', '', 'ccc_curriculum_evaluation');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

echo "=== FIXING EXISTING INCORRECT UNITS ===\n\n";

// Find all records where total_units doesn't match curriculum
echo "1. Finding all records with incorrect total_units...\n";

$fixSql = "SELECT i.id, i.course_code, i.lec_units, i.lab_units, i.total_units as irregular_total,
           c.lec_units as curr_lec, c.lab_units as curr_lab, c.total_units as curr_total
           FROM irregular_db i
           JOIN curriculum c ON BINARY i.course_code = BINARY c.course_code
           WHERE i.total_units != c.total_units";

$result = $conn->query($fixSql);
$fixCount = 0;

if ($result && $result->num_rows > 0) {
    echo "Found {$result->num_rows} records to fix:\n\n";
    
    while ($row = $result->fetch_assoc()) {
        echo "Fixing ID {$row['id']} - {$row['course_code']}:\n";
        echo "  Current: LEC={$row['lec_units']}, LAB={$row['lab_units']}, TOTAL={$row['irregular_total']}\n";
        echo "  Should be: LEC={$row['curr_lec']}, LAB={$row['curr_lab']}, TOTAL={$row['curr_total']}\n";
        
        // Update the record
        $updateSql = "UPDATE irregular_db SET lec_units = ?, lab_units = ?, total_units = ? WHERE id = ?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param('dddi', $row['curr_lec'], $row['curr_lab'], $row['curr_total'], $row['id']);
        
        if ($updateStmt->execute()) {
            $affectedRows = $updateStmt->affected_rows;
            if ($affectedRows > 0) {
                echo "  ✅ Fixed successfully\n";
                $fixCount++;
            } else {
                echo "  ⚠️  No changes made (values may already be correct)\n";
            }
        } else {
            echo "  ❌ Error: " . $updateStmt->error . "\n";
        }
        $updateStmt->close();
        echo "\n";
    }
} else {
    echo "No records found with incorrect total_units.\n";
}

echo "2. Verification - checking specific problematic courses:\n";

// Check CS 101 and IT 101 specifically
$verifySql = "SELECT course_code, lec_units, lab_units, total_units FROM irregular_db WHERE course_code IN ('CS 101', 'IT 101')";
$verifyResult = $conn->query($verifySql);

while ($row = $verifyResult->fetch_assoc()) {
    echo "- {$row['course_code']}: LEC={$row['lec_units']}, LAB={$row['lab_units']}, TOTAL={$row['total_units']}\n";
    
    // Check against curriculum
    $currSql = "SELECT total_units FROM curriculum WHERE course_code = ? LIMIT 1";
    $currStmt = $conn->prepare($currSql);
    $currStmt->bind_param('s', $row['course_code']);
    $currStmt->execute();
    $currResult = $currStmt->get_result();
    if ($currResult && $currResult->num_rows > 0) {
        $currData = $currResult->fetch_assoc();
        if (floatval($row['total_units']) == floatval($currData['total_units'])) {
            echo "  ✅ Matches curriculum ({$currData['total_units']})\n";
        } else {
            echo "  ❌ Still mismatched (curriculum: {$currData['total_units']})\n";
        }
    }
    $currStmt->close();
}

echo "\n=== FIX COMPLETE ===\n";
echo "Total records fixed: {$fixCount}\n";
$conn->close();
?>
