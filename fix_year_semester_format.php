<?php
require_once 'config/db_connect.php';
$conn = new mysqli('localhost', 'root', '', 'ccc_curriculum_evaluation');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

echo "=== FIXING YEAR_SEMESTER FORMAT ===\n\n";

echo "1. Fixing existing records with wrong format (YYYY-S to Y-S):\n";

// Get all records that need fixing (those with 4-digit year format)
$sql = "SELECT id, student_id, course_code, year_level, semester, year_semester 
        FROM irregular_db 
        WHERE year_semester IS NOT NULL 
        AND (year_semester LIKE '____-%' OR year_semester REGEXP '^[0-9]{4}-[0-9]$')";
$result = $conn->query($sql);

$fixedCount = 0;
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $id = $row['id'];
        $studentId = $row['student_id'];
        $courseCode = $row['course_code'];
        $yearLevel = $row['year_level'];
        $semester = $row['semester'];
        $currentYearSem = $row['year_semester'];
        
        // Create correct format
        $correctYearSem = $yearLevel . '-' . $semester;
        
        echo "Fixing ID $id: $courseCode - Student: $studentId\n";
        echo "  Current: $currentYearSem (Year: $yearLevel, Sem: $semester)\n";
        echo "  Correct: $correctYearSem\n";
        
        // Update the record
        $updateSql = "UPDATE irregular_db SET year_semester = ? WHERE id = ?";
        $updateStmt = $conn->prepare($updateSql);
        if ($updateStmt) {
            $updateStmt->bind_param('si', $correctYearSem, $id);
            if ($updateStmt->execute()) {
                echo "  ✅ Fixed successfully\n";
                $fixedCount++;
            } else {
                echo "  ❌ Error: " . $updateStmt->error . "\n";
            }
            $updateStmt->close();
        }
        echo "\n";
    }
} else {
    echo "No records found with wrong format.\n";
}

echo "2. Verification - checking sample records:\n";
$verifySql = "SELECT id, course_code, year_level, semester, year_semester FROM irregular_db ORDER BY id DESC LIMIT 5";
$verifyResult = $conn->query($verifySql);
while ($row = $verifyResult->fetch_assoc()) {
    echo "- ID {$row['id']}: {$row['course_code']} (Year {$row['year_level']}, Sem {$row['semester']}) = {$row['year_semester']}\n";
}

echo "\n=== FIX COMPLETE ===\n";
echo "Total records fixed: $fixedCount\n";
$conn->close();
?>
