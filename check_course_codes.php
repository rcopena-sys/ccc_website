<?php
require_once 'config/db_connect.php';
$conn = new mysqli('localhost', 'root', '', 'ccc_curriculum_evaluation');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

echo "=== CHECKING COURSE CODES ===\n\n";

echo "CS 101 variations in curriculum:\n";
$sql = "SELECT course_code, lec_units, lab_units, total_units FROM curriculum WHERE course_code LIKE '%CS 101%' OR course_code LIKE '%CS101%'";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    echo "- '{$row['course_code']}': LEC={$row['lec_units']}, LAB={$row['lab_units']}, TOTAL={$row['total_units']}\n";
}

echo "\nCS 101 variations in irregular_db:\n";
$sql2 = "SELECT course_code, lec_units, lab_units, total_units FROM irregular_db WHERE course_code LIKE '%CS 101%' OR course_code LIKE '%CS101%'";
$result2 = $conn->query($sql2);
while ($row = $result2->fetch_assoc()) {
    echo "- '{$row['course_code']}': LEC={$row['lec_units']}, LAB={$row['lab_units']}, TOTAL={$row['total_units']}\n";
}

echo "\nIT 101 variations in curriculum:\n";
$sql3 = "SELECT course_code, lec_units, lab_units, total_units FROM curriculum WHERE course_code LIKE '%IT 101%' OR course_code LIKE '%IT101%'";
$result3 = $conn->query($sql3);
while ($row = $result3->fetch_assoc()) {
    echo "- '{$row['course_code']}': LEC={$row['lec_units']}, LAB={$row['lab_units']}, TOTAL={$row['total_units']}\n";
}

echo "\nIT 101 variations in irregular_db:\n";
$sql4 = "SELECT course_code, lec_units, lab_units, total_units FROM irregular_db WHERE course_code LIKE '%IT 101%' OR course_code LIKE '%IT101%'";
$result4 = $conn->query($sql4);
while ($row = $result4->fetch_assoc()) {
    echo "- '{$row['course_code']}': LEC={$row['lec_units']}, LAB={$row['lab_units']}, TOTAL={$row['total_units']}\n";
}

$conn->close();
?>
