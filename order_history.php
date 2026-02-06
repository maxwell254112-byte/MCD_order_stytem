<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Fetch user's orders
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

$order_items = [];
foreach ($orders as $order) {
    $stmt = $pdo->prepare("SELECT oi.*, mi.name, mi.price FROM order_items oi JOIN menu_items mi ON oi.menu_item_id = mi.id WHERE oi.order_id = ?");
    $stmt->execute([$order['id']]);
    $order_items[$order['id']] = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Order History - McDonald's</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .order-card { border:1px solid #ddd; padding:12px; margin-bottom:12px; border-radius:6px; }
        .order-header { display:flex; justify-content:space-between; align-items:center; }
        .order-items table { width:100%; border-collapse:collapse; }
        .order-items th, .order-items td { border:1px solid #eee; padding:6px; text-align:left; }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="logo"><h1>McDonald's</h1></div>
            <div class="user-info">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                <a href="index.php" class="btn-secondary">Home</a>
                <a href="order.php" class="btn-secondary">Order Only</a>
                <a href="order_history.php" class="btn-secondary">Order History</a>
                <a href="logout.php" class="btn-secondary">Logout</a>
            </div>
        </div>
    </header>

    <div class="container">
        <h2>My Order History</h2>

        <?php if (empty($orders)): ?>
            <p class="empty-cart">You have not placed any orders yet.</p>
        <?php else: ?>
            <?php foreach ($orders as $order): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <strong>Order #<?php echo $order['id']; ?></strong>
                            <div style="font-size:0.9em;color:#666;">Placed: <?php echo date('M j, Y g:i A', strtotime($order['created_at'])); ?></div>
                        </div>
                        <div style="text-align:right;">
                            <span class="status-badge status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span>
                            <div style="font-weight:bold;margin-top:6px;">RM <?php echo number_format($order['total_amount'], 2); ?></div>
                            <button class="btn-primary" style="margin-top:8px;padding:6px 12px;font-size:0.9em;" onclick="if(confirm('Are you sure you want to reorder this?')) { window.location.href='order.php?reorder=<?php echo $order['id']; ?>'; }">Reorder</button>
                        </div>
                    </div>

                    <div class="order-items" style="margin-top:10px;">
                        <h4>Items</h4>
                        <table>
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $subtotal = 0; foreach ($order_items[$order['id']] as $it): $line = $it['price'] * $it['quantity']; $subtotal += $line; ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($it['name']); ?></td>
                                        <td><?php echo (int)$it['quantity']; ?></td>
                                        <td>RM <?php echo number_format($it['price'], 2); ?></td>
                                        <td>RM <?php echo number_format($line, 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr>
                                    <td colspan="3" style="text-align:right;"><strong>Total:</strong></td>
                                    <td><strong>RM <?php echo number_format($subtotal, 2); ?></strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>
