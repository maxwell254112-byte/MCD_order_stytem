<?php
session_start();
require_once 'config.php';

// If a guest just placed an order, we saved guest_token to session
$guest_token = $_SESSION['guest_token'] ?? null;

if (!$guest_token && isset($_GET['token'])) {
    $guest_token = $_GET['token'];
    // Optionally store in session for subsequent visits
    $_SESSION['guest_token'] = $guest_token;
}

if (!$guest_token) {
    // show simple form to enter token
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Guest Orders - McDonald's</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="container">
            <h2>View Your Guest Orders</h2>
            <p>Enter your guest order token to view your orders. If you just placed an order, you'll be shown this token on the confirmation screen.</p>
            <form method="GET">
                <div class="input-group">
                    <input type="text" name="token" required>
                    <label>Guest Token</label>
                </div>
                <button class="btn-primary">View Orders</button>
            </form>
            <p style="margin-top: 15px;">If you don't have a token, place an order as guest and copy the token shown on confirmation.</p>
        </div>
    </body>
    </html>
    <?php
    exit();
}

// Fetch orders for this guest token
$stmt = $pdo->prepare("SELECT * FROM orders WHERE guest_token = ? ORDER BY created_at DESC");
$stmt->execute([$guest_token]);
$orders = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html>
<head>
    <title>Your Guest Orders - McDonald's</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Your Orders (Guest)</h2>
        <?php if (empty($orders)): ?>
            <p class="empty-cart">No orders found for this token.</p>
        <?php else: ?>
            <?php foreach ($orders as $order): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div><strong>Order #<?php echo $order['id']; ?></strong></div>
                        <div><strong>Placed:</strong> <?php echo date('M j, Y g:i A', strtotime($order['created_at'])); ?></div>
                    </div>
                    <div class="order-items">
                        <h4>Items</h4>
                        <?php
                        $stmt = $pdo->prepare("SELECT oi.*, mi.name FROM order_items oi JOIN menu_items mi ON oi.menu_item_id = mi.id WHERE oi.order_id = ?");
                        $stmt->execute([$order['id']]);
                        $items = $stmt->fetchAll();
                        ?>
                        <ul>
                        <?php foreach ($items as $it): ?>
                            <li><?php echo htmlspecialchars($it['name']); ?> x <?php echo (int)$it['quantity']; ?> — RM <?php echo number_format($it['price']*$it['quantity'],2); ?></li>
                        <?php endforeach; ?>
                        </ul>
                        <div style="font-weight:bold;">Total: RM <?php echo number_format($order['total_amount'],2); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <div style="margin-top:20px;">
            <a href="index.php" class="btn-secondary">Back to Home</a>
        </div>
    </div>
</body>
</html>
