<?php
/**
 * Password Reset Tool
 * Reset password for any administrator account
 */
session_start();
require_once('db.php');

echo "<h2>Password Reset Tool</h2>";

// Get all users
$users = $pdo->query("SELECT id, nom, email FROM administrateur ORDER BY id")->fetchAll();

if (isset($_POST['reset'])) {
    $userId = $_POST['user_id'];
    $newPassword = $_POST['new_password'];
    
    if (!empty($newPassword)) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("UPDATE administrateur SET password = ? WHERE id = ?");
        $stmt->execute([$hashedPassword, $userId]);
        
        $userInfo = $pdo->prepare("SELECT nom, email FROM administrateur WHERE id = ?");
        $userInfo->execute([$userId]);
        $user = $userInfo->fetch();
        
        echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
        echo "<strong>✅ Password Reset Successful!</strong><br><br>";
        echo "User: <strong>" . htmlspecialchars($user['nom']) . "</strong><br>";
        echo "Email: <strong>" . htmlspecialchars($user['email']) . "</strong><br>";
        echo "New Password: <code style='background: #fff; padding: 5px;'>" . htmlspecialchars($newPassword) . "</code><br><br>";
        echo "<a href='index.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Login Page</a>";
        echo "</div>";
    }
}

echo "<h3>Select a user and set a new password:</h3>";

echo "<form method='post' style='max-width: 500px;'>";
echo "<div style='margin-bottom: 15px;'>";
echo "<label style='display: block; margin-bottom: 5px;'><strong>Select User:</strong></label>";
echo "<select name='user_id' required style='width: 100%; padding: 8px; font-size: 14px;'>";
echo "<option value=''>-- Choose a user --</option>";

foreach ($users as $user) {
    echo "<option value='" . $user['id'] . "'>";
    echo htmlspecialchars($user['email']) . " (" . htmlspecialchars($user['nom']) . ")";
    echo "</option>";
}

echo "</select>";
echo "</div>";

echo "<div style='margin-bottom: 15px;'>";
echo "<label style='display: block; margin-bottom: 5px;'><strong>New Password:</strong></label>";
echo "<input type='text' name='new_password' required placeholder='Enter new password' value='test123' style='width: 100%; padding: 8px; font-size: 14px;'>";
echo "</div>";

echo "<button type='submit' name='reset' style='background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 14px;'>";
echo "Reset Password";
echo "</button>";
echo "</form>";

echo "<hr style='margin: 30px 0;'>";
echo "<h3>Current Users in Database:</h3>";
echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #f0f0f0;'><th>ID</th><th>Name</th><th>Email</th></tr>";

foreach ($users as $user) {
    echo "<tr>";
    echo "<td>" . $user['id'] . "</td>";
    echo "<td>" . htmlspecialchars($user['nom']) . "</td>";
    echo "<td>" . htmlspecialchars($user['email']) . "</td>";
    echo "</tr>";
}

echo "</table>";

echo "<br><br>";
echo "<a href='index.php'>← Back to Login Page</a>";
?>
