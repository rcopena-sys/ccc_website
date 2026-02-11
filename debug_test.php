<?php
// Set session cookie parameters BEFORE starting session
ini_set('session.cookie_path', '/');
ini_set('session.cookie_domain', '');
ini_set('session.cookie_httponly', true);
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.use_strict_mode', true);

session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Debug Test Page</h1>";

echo "<h2>Session Status:</h2>";
echo "<pre>";
echo "Session ID: " . session_id() . "\n";
echo "Session Status: " . (session_status() === PHP_SESSION_ACTIVE ? 'Active' : 'Not Active') . "\n";
echo "Session Data: " . json_encode($_SESSION) . "\n";
echo "</pre>";

echo "<h2>Database Connection:</h2>";
try {
    require_once 'db_connect.php';
    if (isset($conn) && $conn->ping()) {
        echo "✅ Database connection successful\n";
        
        // Test a simple query
        $result = $conn->query("SELECT COUNT(*) as count FROM signin_db");
        if ($result) {
            $row = $result->fetch_assoc();
            echo "✅ Database query successful - User count: " . $row['count'] . "\n";
        } else {
            echo "❌ Database query failed: " . $conn->error . "\n";
        }
    } else {
        echo "❌ Database connection failed\n";
    }
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "\n";
}

echo "<h2>Test Session Data:</h2>";
$_SESSION['test'] = 'working';
$_SESSION['timestamp'] = date('Y-m-d H:i:s');
echo "Set test session data. Refresh to see if it persists.\n";

echo "<h2>Headers:</h2>";
echo "<pre>";
foreach (getallheaders() as $name => $value) {
    echo "$name: $value\n";
}
echo "</pre>";

echo "<h2>Server Info:</h2>";
echo "<pre>";
echo "Request Method: " . $_SERVER['REQUEST_METHOD'] . "\n";
echo "Request URI: " . $_SERVER['REQUEST_URI'] . "\n";
echo "Script Name: " . $_SERVER['SCRIPT_NAME'] . "\n";
echo "HTTP Host: " . $_SERVER['HTTP_HOST'] . "\n";
echo "</pre>";

echo "<p><a href='index.php'>Go to Login Page</a></p>";
?>
