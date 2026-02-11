<?php
require_once 'config/db_connect.php';
$conn = new mysqli('localhost', 'root', '', 'ccc_curriculum_evaluation');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

echo "Checking curriculum table for units with values 2.0, 3.0, 5.0:\n\n";

// Check for courses with these specific unit values
// Check if year_semester column exists
function columnExists($conn, $table, $column) {
    $sql = "SELECT 1 FROM information_schema.columns WHERE table_name = '$table' AND column_name = '$column'";
    $result = $conn->query($sql);
    return $result && $result->num_rows > 0;
}

$yearSemCol = columnExists($conn, 'curriculum', 'year_semester');
if ($yearSemCol) {
    $sql = "SELECT course_code, course_title, lec_units, lab_units, total_units, year_semester AS ys, program 
            FROM curriculum 
            WHERE total_units IN (2.0, 3.0, 5.0) 
               OR lec_units IN (2.0, 3.0, 5.0) 
               OR lab_units IN (2.0, 3.0, 5.0)
            ORDER BY ys, course_code
            LIMIT 10";
} else {
    $sql = "SELECT course_code, course_title, lec_units, lab_units, total_units, year, semester, program 
            FROM curriculum 
            WHERE total_units IN (2.0, 3.0, 5.0) 
               OR lec_units IN (2.0, 3.0, 5.0) 
               OR lab_units IN (2.0, 3.0, 5.0)
            ORDER BY year, semester, course_code
            LIMIT 10";
}

$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    echo "Found courses with these unit values in curriculum:\n";
    while ($row = $result->fetch_assoc()) {
        if ($yearSemCol) {
            echo "- {$row['course_code']}: {$row['course_title']} (Year-Semester {$row['ys']})\n";
        } else {
            echo "- {$row['course_code']}: {$row['course_title']} (Year {$row['year']}, Sem {$row['semester']})\n";
        }
        echo "  LEC: {$row['lec_units']}, LAB: {$row['lab_units']}, TOTAL: {$row['total_units']}\n\n";
    }
} else {
    echo "No courses found with unit values 2.0, 3.0, or 5.0 in curriculum table.\n";
}

echo "\nChecking irregular_db table for these same unit values:\n\n";

$sql2 = "SELECT course_code, course_title, lec_units, lab_units, total_units, year_level, semester 
         FROM irregular_db 
         WHERE total_units IN (2.0, 3.0, 5.0) 
            OR lec_units IN (2.0, 3.0, 5.0) 
            OR lab_units IN (2.0, 3.0, 5.0)
         ORDER BY year_level, semester, course_code
         LIMIT 20";

$result2 = $conn->query($sql2);
if ($result2 && $result2->num_rows > 0) {
    echo "Found courses with these unit values in irregular_db:\n";
    while ($row = $result2->fetch_assoc()) {
        echo "- {$row['course_code']}: {$row['course_title']} (Year {$row['year_level']}, Sem {$row['semester']})\n";
        echo "  LEC: {$row['lec_units']}, LAB: {$row['lab_units']}, TOTAL: {$row['total_units']}\n\n";
    }
} else {
    echo "No courses found with unit values 2.0, 3.0, or 5.0 in irregular_db table.\n";
}

$conn->close();
?>
