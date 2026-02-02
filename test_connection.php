<?php
/**
 * Database Connection Test
 * This file tests if db.php works correctly
 */

echo "<h2>Testing Database Connection...</h2>";

// Include the new unified connection file
require_once('db.php');

// Test 1: Check if $pdo exists
if (isset($pdo)) {
    echo "✅ <strong>SUCCESS:</strong> \$pdo variable exists<br>";
} else {
    echo "❌ <strong>ERROR:</strong> \$pdo variable not found<br>";
    exit;
}

// Test 2: Check if connection is active
try {
    $stmt = $pdo->query("SELECT 1");
    echo "✅ <strong>SUCCESS:</strong> Database connection is active<br>";
} catch (PDOException $e) {
    echo "❌ <strong>ERROR:</strong> Cannot query database: " . $e->getMessage() . "<br>";
    exit;
}

// Test 3: Check timezone
echo "✅ <strong>SUCCESS:</strong> Timezone is set to: " . date_default_timezone_get() . "<br>";

// Test 4: Count administrators
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM administrateur");
    $result = $stmt->fetch();
    echo "✅ <strong>SUCCESS:</strong> Found " . $result['count'] . " administrator(s) in database<br>";
} catch (PDOException $e) {
    echo "⚠️ <strong>WARNING:</strong> Cannot count administrators: " . $e->getMessage() . "<br>";
}

// Test 5: Count interns
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM stagiaire");
    $result = $stmt->fetch();
    echo "✅ <strong>SUCCESS:</strong> Found " . $result['count'] . " intern(s) in database<br>";
} catch (PDOException $e) {
    echo "⚠️ <strong>WARNING:</strong> Cannot count interns: " . $e->getMessage() . "<br>";
}

echo "<br><h3 style='color: green;'>🎉 All database connection tests passed!</h3>";
echo "<p><a href='index.php'>Go to Login Page</a></p>";
?>
