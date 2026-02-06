<?php
session_start();
require_once 'config.php';

// Check if user is admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: admin_login.php');
    exit();
}

// Handle order status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'finish_order') {
    $order_id = $_POST['order_id'];
    
    // Update order status to completed
    $stmt = $pdo->prepare("UPDATE orders SET status = 'completed' WHERE id = ?");
    if ($stmt->execute([$order_id])) {
        $success = "Order #" . $order_id . " marked as completed!";
    } else {
        $error = "Failed to update order status.";
    }
}

// Get all orders with order items (including guest orders)
$stmt = $pdo->prepare("SELECT o.*, COALESCE(u.username, 'Guest') as username FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
$stmt->execute();
$orders = $stmt->fetchAll();

// Get guest orders separately for quick admin access
$guest_orders = [];
if (isset($_GET['guest_token']) && !empty($_GET['guest_token'])) {
    $token = $_GET['guest_token'];
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE guest_token = ? ORDER BY created_at DESC");
    $stmt->execute([$token]);
    $guest_orders = $stmt->fetchAll();
} else {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id IS NULL ORDER BY created_at DESC LIMIT 30");
    $stmt->execute();
    $guest_orders = $stmt->fetchAll();
}

// Get order items for each order
$order_items = [];
foreach ($orders as $order) {
    $stmt = $pdo->prepare("SELECT oi.*, mi.name, mi.price FROM order_items oi JOIN menu_items mi ON oi.menu_item_id = mi.id WHERE oi.order_id = ?");
    $stmt->execute([$order['id']]);
    $order_items[$order['id']] = $stmt->fetchAll();
}

// Get all bookings
$stmt = $pdo->prepare("SELECT b.*, u.username, t.table_number, t.capacity FROM bookings b JOIN users u ON b.user_id = u.id JOIN tables t ON b.table_id = t.id ORDER BY b.booking_date DESC, b.booking_time DESC");
$stmt->execute();
$bookings = $stmt->fetchAll();

// Get food orders for each booking user
$booking_orders = [];
foreach ($bookings as $booking) {
    $stmt = $pdo->prepare("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id WHERE o.user_id = ? AND o.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) ORDER BY o.created_at DESC LIMIT 5");
    $stmt->execute([$booking['user_id']]);
    $booking_orders[$booking['id']] = $stmt->fetchAll();
}

// Get order statistics
$stmt = $pdo->prepare("SELECT COUNT(*) as total_orders, SUM(total_amount) as total_revenue FROM orders");
$stmt->execute();
$stats = $stmt->fetch();

// Get booking statistics
$stmt = $pdo->prepare("SELECT COUNT(*) as total_bookings, 
    SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed_bookings,
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_bookings
    FROM bookings");
$stmt->execute();
$booking_stats = $stmt->fetch();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - McDonald's</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <div class="logo">
                <h1>Admin Dashboard</h1>
            </div>
            <div class="admin-info">
                <span>Welcome, <?php echo $_SESSION['admin_username']; ?>!</span>
                <a href="admin_logout.php" class="btn-secondary">Logout</a>
            </div>
        </div>
    </header>

    <div class="container admin-container">
        <h2>Management Overview</h2>
        
        <?php if (isset($success)): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Orders</h3>
                <div class="stat-number"><?php echo $stats['total_orders'] ?? 0; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Revenue</h3>
                <div class="stat-number">RM <?php echo number_format($stats['total_revenue'] ?? 0, 2); ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Bookings</h3>
                <div class="stat-number"><?php echo $booking_stats['total_bookings'] ?? 0; ?></div>
            </div>
            <div class="stat-card">
                <h3>Pending Bookings</h3>
                <div class="stat-number"><?php echo $booking_stats['pending_bookings'] ?? 0; ?></div>
            </div>
        </div>

        <!-- Orders Section -->
        <div class="admin-section">
            <h3>Customer Orders Details</h3>
            <?php if (empty($orders)): ?>
                <p class="empty-cart">No orders yet</p>
            <?php else: ?>
                <div class="admin-orders-list">
                    <?php foreach ($orders as $order): ?>
                        <div class="order-card">
                            <div class="order-header">
                                <div>
                                    <strong>Order #<?php echo $order['id']; ?></strong>
                                    <span class="status-badge status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span>
                                    <?php if ($order['user_id'] === null): ?>
                                        <span style="background-color: #ff9800; color: white; padding: 4px 8px; border-radius: 3px; font-size: 0.8em; margin-left: 8px;">👤 GUEST</span>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <strong>Customer:</strong> <?php echo $order['username']; ?>
                                </div>
                                <div>
                                    <strong>Date:</strong> <?php echo date('M j, Y g:i A', strtotime($order['created_at'])); ?>
                                </div>
                            </div>
                            
                            <div class="order-items">
                                <h4>Ordered Items:</h4>
                                <table class="items-table">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th>Quantity</th>
                                            <th>Price (each)</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $order_total = 0;
                                        foreach ($order_items[$order['id']] as $item): 
                                            $item_total = $item['price'] * $item['quantity'];
                                            $order_total += $item_total;
                                        ?>
                                            <tr>
                                                <td><?php echo $item['name']; ?></td>
                                                <td><?php echo $item['quantity']; ?></td>
                                                <td>RM <?php echo number_format($item['price'], 2); ?></td>
                                                <td>RM <?php echo number_format($item_total, 2); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr class="total-row">
                                            <td colspan="3"><strong>Order Total:</strong></td>
                                            <td><strong>RM <?php echo number_format($order_total, 2); ?></strong></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            
                            <div class="order-actions">
                                <?php if ($order['status'] != 'completed'): ?>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="action" value="finish_order">
                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                        <button type="submit" class="btn-primary" onclick="return confirm('Mark this order as completed?')">Mark as Cooked</button>
                                    </form>
                                <?php else: ?>
                                    <span class="btn-primary" style="background-color: #4CAF50; cursor: default;">✓ Completed</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Bookings Section -->
        <div class="admin-section">
            <h3>Table Bookings with Orders Status</h3>
            <?php if (empty($bookings)): ?>
                <p class="empty-cart">No bookings yet</p>
            <?php else: ?>
                <div class="admin-bookings-list">
                    <?php foreach ($bookings as $booking): 
                        $has_orders = !empty($booking_orders[$booking['id']]);
                    ?>
                        <div class="booking-card" style="border: 2px solid <?php echo $has_orders ? '#4CAF50' : '#ddd'; ?>; padding: 15px; margin-bottom: 15px; border-radius: 6px;">
                            <div class="booking-header" style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 10px;">
                                <div>
                                    <strong style="font-size: 1.1em;">Booking #<?php echo $booking['id']; ?> - Table <?php echo $booking['table_number']; ?></strong>
                                    <div style="color: #666; font-size: 0.9em; margin-top: 5px;">
                                        <strong>Customer:</strong> <?php echo $booking['username']; ?> | 
                                        <strong>Party Size:</strong> <?php echo $booking['party_size']; ?> people (Table: <?php echo $booking['capacity']; ?> seats)
                                    </div>
                                    <div style="color: #666; font-size: 0.9em; margin-top: 5px;">
                                        <strong>Date & Time:</strong> <?php echo date('M j, Y g:i A', strtotime($booking['booking_date'] . ' ' . $booking['booking_time'])); ?>
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    <span class="status-badge status-<?php echo $booking['status']; ?>" style="margin-bottom: 10px; display: block;"><?php echo ucfirst($booking['status']); ?></span>
                                    <?php if ($has_orders): ?>
                                        <span style="background-color: #4CAF50; color: white; padding: 5px 10px; border-radius: 4px; display: block; font-weight: bold;">✓ HAS ORDERS</span>
                                    <?php else: ?>
                                        <span style="background-color: #ff9800; color: white; padding: 5px 10px; border-radius: 4px; display: block; font-size: 0.85em;">No Orders Yet</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <?php if ($has_orders): ?>
                                <div style="background-color: #f9f9f9; padding: 12px; border-radius: 4px; margin-top: 10px;">
                                    <h4 style="margin: 0 0 10px 0; color: #4CAF50;">📦 Food Orders for This Table:</h4>
                                    <?php foreach ($booking_orders[$booking['id']] as $order): ?>
                                        <div style="background-color: white; padding: 10px; margin-bottom: 10px; border-left: 4px solid #4CAF50; border-radius: 2px;">
                                            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                                                <strong>Order #<?php echo $order['id']; ?></strong>
                                                <span class="status-badge status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span>
                                            </div>
                                            <div style="font-size: 0.9em; color: #666;">
                                                <strong>Total:</strong> RM <?php echo number_format($order['total_amount'], 2); ?> | 
                                                <strong>Placed:</strong> <?php echo date('M j, Y g:i A', strtotime($order['created_at'])); ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Guest Orders Section -->
        <div class="admin-section">
            <h3>Guest Orders</h3>
            <form method="GET" style="margin-bottom:12px;">
                <label style="font-weight:normal;">Search by guest token:</label>
                <input type="text" name="guest_token" value="<?php echo isset($_GET['guest_token']) ? htmlspecialchars($_GET['guest_token']) : ''; ?>" style="margin-left:8px;padding:6px;">
                <button class="btn-primary" style="margin-left:6px;">Search</button>
                <a href="admin_dashboard.php" class="btn-secondary" style="margin-left:6px;">Show Recent</a>
            </form>
            <?php if (empty($guest_orders)): ?>
                <p class="empty-cart">No guest orders found.</p>
            <?php else: ?>
                <?php foreach ($guest_orders as $g): ?>
                    <div class="order-card" style="border-left:4px solid #ff9800; margin-bottom:10px;">
                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <div>
                                <strong>Order #<?php echo $g['id']; ?></strong>
                                <div style="font-size:0.9em;color:#666;">Placed: <?php echo date('M j, Y g:i A', strtotime($g['created_at'])); ?></div>
                            </div>
                            <div style="text-align:right;">
                                <div style="font-weight:bold;">RM <?php echo number_format($g['total_amount'],2); ?></div>
                                <div style="margin-top:6px;"><span style="background:#ff9800;color:#fff;padding:4px 8px;border-radius:4px;">GUEST</span></div>
                            </div>
                        </div>
                        <div style="margin-top:8px;">
                            <?php
                            $stmt = $pdo->prepare("SELECT oi.*, mi.name FROM order_items oi JOIN menu_items mi ON oi.menu_item_id = mi.id WHERE oi.order_id = ?");
                            $stmt->execute([$g['id']]);
                            $items = $stmt->fetchAll();
                            ?>
                            <ul>
                                <?php foreach ($items as $it): ?>
                                    <li><?php echo htmlspecialchars($it['name']); ?> x <?php echo (int)$it['quantity']; ?> — RM <?php echo number_format($it['price']*$it['quantity'],2); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>