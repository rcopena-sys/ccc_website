<?php
require_once 'db_connect.php';

echo "<h2>curriculum table structure:</h2>";
$result = $conn->query("DESCRIBE curriculum");
if ($result) {
    echo "<table border='1'><tr><th>Column</th><th>Type</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>" . htmlspecialchars($row['Field']) . "</td><td>" . htmlspecialchars($row['Type']) . "</td></tr>";
    }
    echo "</table>";
} else {
    echo "Error: " . $conn->error;
}

echo "<h2>Sample data from curriculum:</h2>";
$result = $conn->query("SELECT * FROM curriculum LIMIT 3");
if ($result) {
    echo "<table border='1'>";
    if ($result->num_rows > 0) {
        $fields = $result->fetch_fields();
        echo "<tr>";
        foreach ($fields as $field) {
            echo "<th>" . htmlspecialchars($field->name) . "</th>";
        }
        echo "</tr>";
        
        $result->data_seek(0);
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            foreach ($row as $key => $value) {
                echo "<td>" . htmlspecialchars($value) . "</td>";
            }
            echo "</tr>";
        }
    }
    echo "</table>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
