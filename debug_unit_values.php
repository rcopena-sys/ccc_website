<?php
require_once 'config/db_connect.php';
$conn = new mysqli('localhost', 'root', '', 'ccc_curriculum_evaluation');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

echo "=== DEBUG: Unit Values Issue ===\n\n";

echo "1. Checking curriculum table for courses with unit values 2.0, 3.0, 5.0:\n";
$sql = "SELECT course_code, course_title, lec_units, lab_units, total_units, year, semester, program 
        FROM curriculum 
        WHERE total_units IN (2.0, 3.0, 5.0) 
           OR lec_units IN (2.0, 3.0, 5.0) 
           OR lab_units IN (2.0, 3.0, 5.0)
        ORDER BY year, semester, course_code
        LIMIT 10";

$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "- {$row['course_code']}: {$row['course_title']} (Year {$row['year']}, Sem {$row['semester']}, {$row['program']})\n";
        echo "  LEC: {$row['lec_units']}, LAB: {$row['lab_units']}, TOTAL: {$row['total_units']}\n\n";
    }
} else {
    echo "No courses found with unit values 2.0, 3.0, or 5.0 in curriculum table.\n\n";
}

echo "2. Checking irregular_db table for courses with these same unit values:\n";
$sql2 = "SELECT course_code, course_title, lec_units, lab_units, total_units, year_level, semester, program, student_id
         FROM irregular_db 
         WHERE total_units IN (2.0, 3.0, 5.0) 
            OR lec_units IN (2.0, 3.0, 5.0) 
            OR lab_units IN (2.0, 3.0, 5.0)
         ORDER BY year_level, semester, course_code
         LIMIT 10";

$result2 = $conn->query($sql2);
if ($result2 && $result2->num_rows > 0) {
    while ($row = $result2->fetch_assoc()) {
        echo "- {$row['course_code']}: {$row['course_title']} (Student: {$row['student_id']}, Year {$row['year_level']}, Sem {$row['semester']}, {$row['program']})\n";
        echo "  LEC: {$row['lec_units']}, LAB: {$row['lab_units']}, TOTAL: {$row['total_units']}\n\n";
    }
} else {
    echo "No courses found with unit values 2.0, 3.0, or 5.0 in irregular_db table.\n\n";
}

echo "3. Sample comparison - checking if same courses exist in both tables:\n";
$sql3 = "SELECT c.course_code, c.course_title, c.lec_units, c.lec_units, c.total_units, c.year, c.semester
         FROM curriculum c
         WHERE c.total_units IN (2.0, 3.0, 5.0)
         ORDER BY c.year, c.semester, c.course_code
         LIMIT 5";

$result3 = $conn->query($sql3);
if ($result3 && $result3->num_rows > 0) {
    while ($row = $result3->fetch_assoc()) {
        echo "Curriculum: {$row['course_code']} - Units: {$row['total_units']}\n";
        
        // Check if same course exists in irregular_db
        $sql4 = "SELECT lec_units, lab_units, total_units FROM irregular_db WHERE course_code = ? LIMIT 1";
        $stmt4 = $conn->prepare($sql4);
        $stmt4->bind_param('s', $row['course_code']);
        $stmt4->execute();
        $result4 = $stmt4->get_result();
        if ($result4 && $result4->num_rows > 0) {
            $irregular = $result4->fetch_assoc();
            echo "  Irregular_db: LEC: {$irregular['lec_units']}, LAB: {$irregular['lab_units']}, TOTAL: {$irregular['total_units']}\n";
        } else {
            echo "  Not found in irregular_db\n";
        }
        $stmt4->close();
        echo "\n";
    }
}

$conn->close();
?>
