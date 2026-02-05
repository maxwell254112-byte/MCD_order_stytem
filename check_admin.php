<?php
require_once 'config.php';

echo "Checking admin account...\n\n";

// Check if admin user exists
$stmt = $pdo->prepare("SELECT id, username, is_admin FROM users WHERE username = 'admin'");
$stmt->execute();
$user = $stmt->fetch();

if ($user) {
    echo "Admin user found:\n";
    echo "ID: " . $user['id'] . "\n";
    echo "Username: " . $user['username'] . "\n";
    echo "Is Admin: " . $user['is_admin'] . "\n";
    
    // Check password
    $stmt = $pdo->prepare("SELECT password FROM users WHERE username = 'admin'");
    $stmt->execute();
    $result = $stmt->fetch();
    
    if ($result && password_verify('admin123', $result['password'])) {
        echo "Password verification: SUCCESS\n";
    } else {
        echo "Password verification: FAILED\n";
        echo "Recreating admin account...\n";
        
        // Recreate admin account
        $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ?, is_admin = 1 WHERE username = 'admin'");
        $stmt->execute([$admin_password]);
        echo "Admin account recreated successfully!\n";
    }
} else {
    echo "Admin user not found. Creating new admin account...\n";
    
    // Create admin user
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, is_admin) VALUES ('admin', 'admin@mcdonalds.com', ?, 1)");
    $stmt->execute([$admin_password]);
    echo "Admin account created successfully!\n";
}

echo "\nAdmin login credentials:\n";
echo "Username: admin\n";
echo "Password: admin123\n";
?>