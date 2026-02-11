<?php
require_once 'config/db_connect.php';
$conn = new mysqli('localhost', 'root', '', 'ccc_curriculum_evaluation');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

echo "=== FIXING TOTAL_UNITS IN IRREGULAR_DB ===\n\n";

// First, let's identify all the discrepancies
echo "1. Finding discrepancies between curriculum and irregular_db:\n\n";

$discrepancies = [];

// Get all courses from irregular_db
$sql = "SELECT DISTINCT course_code FROM irregular_db";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $courseCode = $row['course_code'];
        
        // Get curriculum data
        $currSql = "SELECT lec_units, lab_units, total_units FROM curriculum WHERE course_code = ? LIMIT 1";
        $currStmt = $conn->prepare($currSql);
        $currStmt->bind_param('s', $courseCode);
        $currStmt->execute();
        $currResult = $currStmt->get_result();
        
        if ($currResult && $currResult->num_rows > 0) {
            $currData = $currResult->fetch_assoc();
            $currTotal = floatval($currData['total_units']);
            
            // Get irregular_db data
            $irregSql = "SELECT lec_units, lab_units, total_units FROM irregular_db WHERE course_code = ? LIMIT 1";
            $irregStmt = $conn->prepare($irregSql);
            $irregStmt->bind_param('s', $courseCode);
            $irregStmt->execute();
            $irregResult = $irregStmt->get_result();
            
            if ($irregResult && $irregResult->num_rows > 0) {
                $irregData = $irregResult->fetch_assoc();
                $irregTotal = floatval($irregData['total_units']);
                
                // Check if there's a discrepancy
                if ($currTotal != $irregTotal) {
                    $discrepancies[] = [
                        'course_code' => $courseCode,
                        'curriculum_total' => $currTotal,
                        'irregular_total' => $irregTotal,
                        'curr_lec' => floatval($currData['lec_units']),
                        'curr_lab' => floatval($currData['lab_units']),
                        'irreg_lec' => floatval($irregData['lec_units']),
                        'irreg_lab' => floatval($irregData['lab_units'])
                    ];
                    
                    echo "- {$courseCode}: Curriculum={$currTotal}, Irregular={$irregTotal} (DIFFERENCE)\n";
                    echo "  Curriculum: LEC={$currData['lec_units']}, LAB={$currData['lab_units']}\n";
                    echo "  Irregular: LEC={$irregData['lec_units']}, LAB={$irregData['lab_units']}\n\n";
                }
            }
            $irregStmt->close();
        }
        $currStmt->close();
    }
}

if (empty($discrepancies)) {
    echo "No discrepancies found. All total_units match!\n";
    $conn->close();
    exit;
}

echo "\n2. Fixing discrepancies...\n\n";

// Fix all discrepancies
foreach ($discrepancies as $discrepancy) {
    $courseCode = $discrepancy['course_code'];
    $correctTotal = $discrepancy['curriculum_total'];
    $correctLec = $discrepancy['curr_lec'];
    $correctLab = $discrepancy['curr_lab'];
    
    echo "Fixing {$courseCode}:\n";
    echo "  From: LEC={$discrepancy['irreg_lec']}, LAB={$discrepancy['irreg_lab']}, TOTAL={$discrepancy['irregular_total']}\n";
    echo "  To:   LEC={$correctLec}, LAB={$correctLab}, TOTAL={$correctTotal}\n";
    
    // Update all records for this course in irregular_db
    $updateSql = "UPDATE irregular_db SET lec_units = ?, lab_units = ?, total_units = ? WHERE course_code = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param('ddds', $correctLec, $correctLab, $correctTotal, $courseCode);
    
    if ($updateStmt->execute()) {
        $affectedRows = $updateStmt->affected_rows;
        echo "  ✅ Updated {$affectedRows} record(s)\n\n";
    } else {
        echo "  ❌ Error: " . $updateStmt->error . "\n\n";
    }
    $updateStmt->close();
}

echo "3. Verification - checking fixed records:\n\n";

// Verify the fixes
foreach ($discrepancies as $discrepancy) {
    $courseCode = $discrepancy['course_code'];
    
    $verifySql = "SELECT lec_units, lab_units, total_units FROM irregular_db WHERE course_code = ? LIMIT 1";
    $verifyStmt = $conn->prepare($verifySql);
    $verifyStmt->bind_param('s', $courseCode);
    $verifyStmt->execute();
    $verifyResult = $verifyStmt->get_result();
    
    if ($verifyResult && $verifyResult->num_rows > 0) {
        $verifyData = $verifyResult->fetch_assoc();
        echo "- {$courseCode}: LEC={$verifyData['lec_units']}, LAB={$verifyData['lab_units']}, TOTAL={$verifyData['total_units']}\n";
        
        if (floatval($verifyData['total_units']) == $discrepancy['curriculum_total']) {
            echo "  ✅ FIXED - Now matches curriculum\n";
        } else {
            echo "  ❌ STILL BROKEN\n";
        }
    }
    $verifyStmt->close();
}

echo "\n=== FIX COMPLETE ===\n";
$conn->close();
?>
