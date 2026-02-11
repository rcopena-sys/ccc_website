<?php
require_once 'config/db_connect.php';
$conn = new mysqli('localhost', 'root', '', 'ccc_curriculum_evaluation');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

echo "=== TESTING CLASSIFICATION UPDATE ===\n\n";

echo "1. Current classifications in signin_db:\n";
$sql = "SELECT student_id, classification FROM signin_db WHERE classification IS NOT NULL ORDER BY student_id LIMIT 10";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    echo "- {$row['student_id']}: {$row['classification']}\n";
}

echo "\n2. Students with irregular subjects:\n";
$sql2 = "SELECT DISTINCT student_id FROM irregular_db ORDER BY student_id LIMIT 10";
$result2 = $conn->query($sql2);
while ($row = $result2->fetch_assoc()) {
    $studentId = $row['student_id'];
    
    // Check their current classification
    $checkSql = "SELECT classification FROM signin_db WHERE student_id = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param('s', $studentId);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    $classification = 'Not found';
    if ($checkResult && $checkResult->num_rows > 0) {
        $classRow = $checkResult->fetch_assoc();
        $classification = $classRow['classification'] ?? 'NULL';
    }
    $checkStmt->close();
    
    echo "- {$studentId}: {$classification}\n";
}

echo "\n3. Testing manual update for a sample student:\n";
// Find a student with irregular subjects
$testSql = "SELECT DISTINCT student_id FROM irregular_db LIMIT 1";
$testResult = $conn->query($testSql);
if ($testResult && $testResult->num_rows > 0) {
    $testRow = $testResult->fetch_assoc();
    $testStudentId = $testRow['student_id'];
    
    echo "Testing with student: {$testStudentId}\n";
    
    // Check current classification
    $currentSql = "SELECT classification FROM signin_db WHERE student_id = ?";
    $currentStmt = $conn->prepare($currentSql);
    $currentStmt->bind_param('s', $testStudentId);
    $currentStmt->execute();
    $currentResult = $currentStmt->get_result();
    $currentClass = 'NULL';
    if ($currentResult && $currentResult->num_rows > 0) {
        $currentRow = $currentResult->fetch_assoc();
        $currentClass = $currentRow['classification'] ?? 'NULL';
    }
    $currentStmt->close();
    
    echo "Current classification: {$currentClass}\n";
    
    // Perform the update
    $updateSql = "UPDATE signin_db SET classification = 'irregular' WHERE student_id = ? AND (classification IS NULL OR classification != 'irregular')";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param('s', $testStudentId);
    $updateResult = $updateStmt->execute();
    $affectedRows = $updateStmt->affected_rows;
    $updateStmt->close();
    
    echo "Update executed. Affected rows: {$affectedRows}\n";
    
    // Check new classification
    $newSql = "SELECT classification FROM signin_db WHERE student_id = ?";
    $newStmt = $conn->prepare($newSql);
    $newStmt->bind_param('s', $testStudentId);
    $newStmt->execute();
    $newResult = $newStmt->get_result();
    $newClass = 'NULL';
    if ($newResult && $newResult->num_rows > 0) {
        $newRow = $newResult->fetch_assoc();
        $newClass = $newRow['classification'] ?? 'NULL';
    }
    $newStmt->close();
    
    echo "New classification: {$newClass}\n";
} else {
    echo "No students found in irregular_db for testing.\n";
}

$conn->close();
echo "\n=== TEST COMPLETE ===\n";
?>
