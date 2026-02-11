<?php
require_once 'config/db_connect.php';
$conn = new mysqli('localhost', 'root', '', 'ccc_curriculum_evaluation');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

echo "=== FIXING IRREGULAR_DB STRUCTURE ===\n\n";

echo "1. Dropping the generated total_units column...\n";
$dropSql = "ALTER TABLE irregular_db DROP COLUMN total_units";
$result = $conn->query($dropSql);
if ($result) {
    echo "✅ Generated total_units column dropped successfully.\n";
} else {
    echo "❌ Failed to drop total_units column: " . $conn->error . "\n";
}

echo "\n2. Adding regular total_units column...\n";
$addSql = "ALTER TABLE irregular_db ADD COLUMN total_units decimal(3,1) DEFAULT 0.0 AFTER lab_units";
$result = $conn->query($addSql);
if ($result) {
    echo "✅ Regular total_units column added successfully.\n";
} else {
    echo "❌ Failed to add total_units column: " . $conn->error . "\n";
}

echo "\n3. Updating all records with correct total_units from curriculum...\n";
$updateSql = "UPDATE irregular_db i
             JOIN curriculum c ON BINARY i.course_code = BINARY c.course_code
             SET i.total_units = c.total_units";
$result = $conn->query($updateSql);
if ($result) {
    echo "✅ Updated {$conn->affected_rows} records with correct total_units.\n";
} else {
    echo "❌ Failed to update records: " . $conn->error . "\n";
}

echo "\n4. Verification:\n";
$verifySql = "SELECT i.course_code, i.lec_units, i.lab_units, i.total_units as irregular_total,
              c.total_units as curriculum_total
              FROM irregular_db i
              JOIN curriculum c ON BINARY i.course_code = BINARY c.course_code
              WHERE i.course_code IN ('CS 101', 'IT 101')
              ORDER BY i.course_code";
$verifyResult = $conn->query($verifySql);

while ($row = $verifyResult->fetch_assoc()) {
    echo "- {$row['course_code']}: LEC={$row['lec_units']}, LAB={$row['lab_units']}\n";
    echo "  Irregular TOTAL: {$row['irregular_total']}, Curriculum TOTAL: {$row['curriculum_total']}\n";
    if (floatval($row['irregular_total']) == floatval($row['curriculum_total'])) {
        echo "  ✅ MATCHES\n";
    } else {
        echo "  ❌ MISMATCH\n";
    }
    echo "\n";
}

echo "\n=== STRUCTURE FIX COMPLETE ===\n";
$conn->close();
?>
