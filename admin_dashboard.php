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

// Get all orders with order items
$stmt = $pdo->prepare("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
$stmt->execute();
$orders = $stmt->fetchAll();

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
            <h3>Table Bookings</h3>
            <?php if (empty($bookings)): ?>
                <p class="empty-cart">No bookings yet</p>
            <?php else: ?>
                <div class="admin-table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Customer</th>
                                <th>Table</th>
                                <th>Capacity</th>
                                <th>Date & Time</th>
                                <th>Party Size</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $booking): ?>
                                <tr>
                                    <td>#<?php echo $booking['id']; ?></td>
                                    <td><?php echo $booking['username']; ?></td>
                                    <td><?php echo $booking['table_number']; ?></td>
                                    <td><?php echo $booking['capacity']; ?> seats</td>
                                    <td><?php echo date('M j, Y', strtotime($booking['booking_date'])); ?><br>
                                        <?php echo date('g:i A', strtotime($booking['booking_time'])); ?></td>
                                    <td><?php echo $booking['party_size']; ?> people</td>
                                    <td><span class="status-badge status-<?php echo $booking['status']; ?>"><?php echo ucfirst($booking['status']); ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>