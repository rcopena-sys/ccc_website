<?php
require_once 'config/db_connect.php';
$conn = new mysqli('localhost', 'root', '', 'ccc_curriculum_evaluation');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

echo "=== DEBUGGING YEAR_SEMESTER ISSUE ===\n\n";

echo "1. Checking current year_semester values in irregular_db:\n";
$sql = "SELECT id, student_id, course_code, year_level, semester, year_semester FROM irregular_db ORDER BY id DESC LIMIT 10";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    echo "- ID: {$row['id']}, Student: {$row['student_id']}, Course: {$row['course_code']}\n";
    echo "  Year: {$row['year_level']}, Sem: {$row['semester']}, Year_Sem: " . ($row['year_semester'] ?? 'NULL') . "\n\n";
}

echo "2. Testing manual year_semester update:\n";
// Find a record with NULL year_semester
$testSql = "SELECT id, student_id, course_code, year_level, semester FROM irregular_db WHERE year_semester IS NULL LIMIT 1";
$testResult = $conn->query($testSql);
if ($testResult && $testResult->num_rows > 0) {
    $testRow = $testResult->fetch_assoc();
    $id = $testRow['id'];
    $studentId = $testRow['student_id'];
    $courseCode = $testRow['course_code'];
    $yearLevel = $testRow['year_level'];
    $semester = $testRow['semester'];
    
    echo "Testing with record: ID $id, $courseCode (Year $yearLevel, Sem $semester)\n";
    
    // Create year_semester in the format you want
    $yearSem = $yearLevel . '-' . $semester;
    echo "Generated year_semester: $yearSem\n";
    
    // Update the record
    $updateSql = "UPDATE irregular_db SET year_semester = ? WHERE id = ?";
    $updateStmt = $conn->prepare($updateSql);
    if ($updateStmt) {
        $updateStmt->bind_param('si', $yearSem, $id);
        $result = $updateStmt->execute();
        $affected = $updateStmt->affected_rows;
        echo "Update result: " . ($result ? 'SUCCESS' : 'FAILED') . ", Affected rows: $affected\n";
        if (!$result) {
            echo "Error: " . $updateStmt->error . "\n";
        }
        $updateStmt->close();
    } else {
        echo "Failed to prepare statement: " . $conn->error . "\n";
    }
    
    // Verify the update
    $verifySql = "SELECT year_semester FROM irregular_db WHERE id = ?";
    $verifyStmt = $conn->prepare($verifySql);
    if ($verifyStmt) {
        $verifyStmt->bind_param('i', $id);
        $verifyStmt->execute();
        $verifyResult = $verifyStmt->get_result();
        if ($verifyResult && $verifyResult->num_rows > 0) {
            $verifyRow = $verifyResult->fetch_assoc();
            echo "New year_semester value: " . ($verifyRow['year_semester'] ?? 'NULL') . "\n";
        }
        $verifyStmt->close();
    }
} else {
    echo "No records with NULL year_semester found.\n";
}

echo "\n3. Checking if currentYear and currentSem globals are set:\n";
// Simulate the global variables that should be set in stueval.php
$GLOBALS['currentYear'] = $GLOBALS['currentYear'] ?? date('Y');
$GLOBALS['currentSem'] = $GLOBALS['currentSem'] ?? 1;

$currentYear = $GLOBALS['currentYear'] ?? date('Y');
$currentSem = $GLOBALS['currentSem'] ?? 1;
echo "CurrentYear: $currentYear, CurrentSem: $currentSem\n";

$yearSem = $currentYear . '-' . $currentSem;
echo "Generated year_semester format: $yearSem\n";

$conn->close();
echo "\n=== DEBUG COMPLETE ===\n";
?>
