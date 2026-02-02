<?php
/**
 * Debug Login Issue
 * This file helps diagnose why password verification fails
 */
session_start();
require_once('db.php');

echo "<h2>Login Debug Tool</h2>";

// Test with your email
$testEmail = "test@admin.com";  // Change this to the email you registered with

echo "<h3>1. Checking user in database...</h3>";

$stmt = $pdo->prepare("SELECT * FROM administrateur WHERE email = ?");
$stmt->execute([$testEmail]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    echo "✅ User found!<br>";
    echo "- ID: " . $user['id'] . "<br>";
    echo "- Nom: " . htmlspecialchars($user['nom']) . "<br>";
    echo "- Email: " . htmlspecialchars($user['email']) . "<br>";
    echo "- Password (stored): <code>" . htmlspecialchars(substr($user['password'], 0, 20)) . "...</code><br>";
    echo "- Password length: " . strlen($user['password']) . " characters<br>";
    
    // Check if password looks like a hash
    if (strlen($user['password']) > 50 && substr($user['password'], 0, 4) === '$2y$') {
        echo "✅ Password is properly hashed (bcrypt)<br>";
        $isHashed = true;
    } else {
        echo "⚠️ Password appears to be plain text or old format<br>";
        $isHashed = false;
    }
    
    echo "<h3>2. Testing password verification...</h3>";
    
    // Test with what you registered with
    $testPassword = "test123";  // Change this to the password you used
    
    echo "Testing password: <code>" . htmlspecialchars($testPassword) . "</code><br><br>";
    
    // Test 1: password_verify
    $result1 = password_verify($testPassword, $user['password']);
    echo "password_verify() result: " . ($result1 ? "✅ MATCH" : "❌ NO MATCH") . "<br>";
    
    // Test 2: Check with htmlspecialchars applied (like registration does)
    $testPasswordEscaped = htmlspecialchars($testPassword);
    $result2 = password_verify($testPasswordEscaped, $user['password']);
    echo "password_verify() with htmlspecialchars: " . ($result2 ? "✅ MATCH" : "❌ NO MATCH") . "<br>";
    
    // Test 3: Direct string comparison (for plain text passwords)
    $result3 = ($user['password'] === $testPassword);
    echo "Direct comparison (plain text): " . ($result3 ? "✅ MATCH" : "❌ NO MATCH") . "<br>";
    
    // Test 4: hash_equals for plain text
    if (!$isHashed) {
        $result4 = hash_equals($user['password'], $testPassword);
        echo "hash_equals() for plain text: " . ($result4 ? "✅ MATCH" : "❌ NO MATCH") . "<br>";
    }
    
    echo "<h3>3. Diagnosis...</h3>";
    
    if ($result1 || $result2) {
        echo "<span style='color:green'>✅ Password should work! The login code might have an issue.</span><br>";
    } else if ($result3 || (!$isHashed && isset($result4) && $result4)) {
        echo "<span style='color:orange'>⚠️ Password is stored as plain text. The legacy handler should work.</span><br>";
    } else {
        echo "<span style='color:red'>❌ Password doesn't match. Possible causes:</span><br>";
        echo "- You're using a different password than when you registered<br>";
        echo "- The registration used htmlspecialchars() but login doesn't<br>";
        echo "- The password in database is corrupted<br>";
    }
    
    echo "<h3>4. Quick Fix - Reset password hash...</h3>";
    echo "<form method='post'>";
    echo "<input type='hidden' name='reset_password' value='1'>";
    echo "<input type='text' name='new_password' placeholder='Enter new password' value='test123'>";
    echo "<button type='submit'>Reset Password for this user</button>";
    echo "</form>";
    
    if (isset($_POST['reset_password'])) {
        $newPassword = $_POST['new_password'];
        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $update = $pdo->prepare("UPDATE administrateur SET password = ? WHERE email = ?");
        $update->execute([$newHash, $testEmail]);
        
        echo "<br><span style='color:green'>✅ Password reset to: <code>" . htmlspecialchars($newPassword) . "</code></span><br>";
        echo "<strong>Now try logging in with this password!</strong><br>";
    }
    
} else {
    echo "❌ User not found with email: " . htmlspecialchars($testEmail) . "<br>";
    echo "<br>Available users in database:<br>";
    
    $all = $pdo->query("SELECT id, nom, email FROM administrateur")->fetchAll();
    foreach ($all as $u) {
        echo "- " . htmlspecialchars($u['email']) . " (" . htmlspecialchars($u['nom']) . ")<br>";
    }
}
?>

<br><br>
<a href="index.php">← Back to Login Page</a>
