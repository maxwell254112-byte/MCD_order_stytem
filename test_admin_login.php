<?php
require_once 'config.php';

$username = 'admin';
$password = 'admin123';

echo "Testing admin login query...\n\n";

// Test the exact query used in admin_login.php
$stmt = $pdo->prepare("SELECT id, username, password, is_admin FROM users WHERE username = ? AND is_admin = 1");
$stmt->execute([$username]);
$admin = $stmt->fetch();

echo "Query result:\n";
print_r($admin);

if ($admin) {
    echo "\nPassword verification: ";
    if (password_verify($password, $admin['password'])) {
        echo "SUCCESS\n";
        echo "Admin can login!\n";
    } else {
        echo "FAILED\n";
    }
} else {
    echo "\nNo admin user found with is_admin = 1\n";
}
?>