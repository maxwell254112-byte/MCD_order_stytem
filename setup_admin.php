<?php
require_once 'config.php';

// Add admin column to users table
try {
    $stmt = $pdo->prepare("ALTER TABLE users ADD COLUMN is_admin TINYINT(1) DEFAULT 0");
    $stmt->execute();
    echo "Admin column added to users table\n";
} catch (PDOException $e) {
    echo "Column may already exist: " . $e->getMessage() . "\n";
}

// Create admin user (password: admin123)
$admin_username = 'admin';
$admin_email = 'admin@mcdonalds.com';
$admin_password = password_hash('admin123', PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT IGNORE INTO users (username, email, password, is_admin) VALUES (?, ?, ?, 1)");
$stmt->execute([$admin_username, $admin_email, $admin_password]);

echo "Admin user created:\n";
echo "Username: admin\n";
echo "Password: admin123\n";
echo "Email: admin@mcdonalds.com\n";
?>