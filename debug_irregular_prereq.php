<?php
require_once 'config/db_connect.php';
$conn = new mysqli('localhost', 'root', '', 'ccc_curriculum_evaluation');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Get a sample student ID from irregular_db
$result = $conn->query('SELECT DISTINCT student_id FROM irregular_db LIMIT 1');
$student = $result->fetch_assoc();
$student_id = $student['student_id'];

echo "Debugging prerequisites for student: $student_id\n\n";

// Check what courses this student has in irregular_db
$stmt = $conn->prepare("
    SELECT 
        i.course_code, 
        i.course_title, 
        i.prerequisites,
        i.year_level,
        i.semester
    FROM irregular_db i
    WHERE i.student_id = ? 
    AND i.year_level = 1 
    AND i.semester = 2
");
$stmt->bind_param('s', $student_id);
$stmt->execute();
$result = $stmt->get_result();

echo "Courses for student $student_id (Year 1, Sem 2):\n";
while ($row = $result->fetch_assoc()) {
    echo "- " . $row['course_code'] . ": " . $row['course_title'] . "\n";
    echo "  Prerequisites: " . ($row['prerequisites'] ?? 'NULL') . "\n\n";
}

$conn->close();
?>
