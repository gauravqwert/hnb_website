<?php
require_once 'config/database.php';

// This script will reset admin password to 'admin123'
$new_password = 'hnb.12345';
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Update admin password
$stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = 'admin'");
$result = $stmt->execute([$hashed_password]);

if($result && $stmt->rowCount() > 0) {
    echo "✅ Admin password has been reset successfully!<br>";
    echo "Username: admin<br>";
    echo "Password: hnb.12345<br>";
} else {
    // If admin doesn't exist, create it
    $stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
    $result = $stmt->execute(['admin', $hashed_password]);
    
    if($result) {
        echo "✅ Admin account created successfully!<br>";
        echo "Username: admin<br>";
        echo "Password: admin123<br>";
    } else {
        echo "❌ Error: Could not reset/create admin account.<br>";
    }
}

// Test password verification
$test_verify = password_verify('admin123', $hashed_password);
echo "<br>Password verification test: " . ($test_verify ? "✅ PASSED" : "❌ FAILED");
?>