<?php
require_once 'config/db_connect.php';
$conn = new mysqli('localhost', 'root', '', 'ccc_curriculum_evaluation');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

echo "=== DEBUGGING IRREGULAR_DB RECORDS ===\n\n";

echo "All records for CS 101:\n";
$sql = "SELECT * FROM irregular_db WHERE course_code = 'CS 101'";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "ID: {$row['id']}, Student: {$row['student_id']}, Course: '{$row['course_code']}', Title: '{$row['course_title']}'\n";
        echo "  LEC: {$row['lec_units']}, LAB: {$row['lab_units']}, TOTAL: {$row['total_units']}\n";
        echo "  Year: {$row['year_level']}, Sem: {$row['semester']}, Program: {$row['program']}, Status: {$row['status']}\n\n";
    }
} else {
    echo "No records found for CS 101\n";
}

echo "All records for IT 101:\n";
$sql2 = "SELECT * FROM irregular_db WHERE course_code = 'IT 101'";
$result2 = $conn->query($sql2);
if ($result2 && $result2->num_rows > 0) {
    while ($row = $result2->fetch_assoc()) {
        echo "ID: {$row['id']}, Student: {$row['student_id']}, Course: '{$row['course_code']}', Title: '{$row['course_title']}'\n";
        echo "  LEC: {$row['lec_units']}, LAB: {$row['lab_units']}, TOTAL: {$row['total_units']}\n";
        echo "  Year: {$row['year_level']}, Sem: {$row['semester']}, Program: {$row['program']}, Status: {$row['status']}\n\n";
    }
} else {
    echo "No records found for IT 101\n";
}

$conn->close();
?>
