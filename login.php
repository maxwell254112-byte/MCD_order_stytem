<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['login_success'] = "Login successful! Welcome back, " . $user['username'] . "!";
        header('Location: order.php');
        exit();
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>McDonald's - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-form">
            <div class="logo">
                <h1>McDonald's</h1>
                <p>Welcome Back!</p>
            </div>
            
            <?php if (isset($_GET['registered'])): ?>
                <div class="success" style="padding: 12px; background-color: #efe; border: 1px solid #9f9; border-radius: 4px; margin-bottom: 15px;">
                    <strong>✓ Registration successful! Please login with your new account.</strong>
                </div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="error" style="padding: 12px; background-color: #fee; border: 1px solid #f99; border-radius: 4px; margin-bottom: 15px;">
                    <strong>❌ <?php echo $error; ?></strong>
                    <button type="button" class="btn-secondary" onclick="location.reload();" style="margin-top: 10px; display: block; width: 100%;">Try Again</button>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="input-group">
                    <input type="text" name="username" required>
                    <label>Username</label>
                </div>
                
                <div class="input-group">
                    <input type="password" name="password" required>
                    <label>Password</label>
                </div>
                
                <button type="submit" class="btn-primary">Login</button>
            </form>
            
            <div class="links">
                <p>Don't have an account? <a href="register.php">Register here</a></p>
                <p style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #ddd; text-align: center;">
                    <small style="color: #666;">Want to order without an account?</small><br>
                    <a href="order.php" class="btn-secondary" style="display: block; text-align: center; padding: 10px; margin-top: 8px;">Order as Guest</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>