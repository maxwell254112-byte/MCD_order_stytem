<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Handle booking cancellation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'cancel') {
    $booking_id = $_POST['booking_id'];
    
    // Get booking details
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ? AND user_id = ?");
    $stmt->execute([$booking_id, $_SESSION['user_id']]);
    $booking = $stmt->fetch();
    
    if ($booking) {
        // Update booking status to cancelled
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ?");
        $stmt->execute([$booking_id]);
        
        // Release the table
        $stmt = $pdo->prepare("UPDATE tables SET status = 'available' WHERE id = ?");
        $stmt->execute([$booking['table_id']]);
        
        $success = "Booking cancelled successfully!";
    } else {
        $error = "Could not find booking to cancel.";
    }
}

// Handle booking submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !isset($_POST['action'])) {
    $table_id = $_POST['table_id'];
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];
    $party_size = $_POST['party_size'];
    $special_requests = $_POST['special_requests'];
    
    // Check if table is available
    $stmt = $pdo->prepare("SELECT status FROM tables WHERE id = ? AND status = 'available'");
    $stmt->execute([$table_id]);
    
    if ($stmt->rowCount() > 0) {
        // Create booking
        $stmt = $pdo->prepare("INSERT INTO bookings (user_id, table_id, booking_date, booking_time, party_size, special_requests) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $table_id, $booking_date, $booking_time, $party_size, $special_requests]);
        
        // Update table status
        $stmt = $pdo->prepare("UPDATE tables SET status = 'reserved' WHERE id = ?");
        $stmt->execute([$table_id]);
        
        $success = "Table booked successfully!";
    } else {
        $error = "Selected table is not available. Please choose another table.";
    }
}

// Get available tables
$stmt = $pdo->prepare("SELECT * FROM tables WHERE status = 'available' ORDER BY capacity, table_number");
$stmt->execute();
$available_tables = $stmt->fetchAll();

// Get user's bookings
$stmt = $pdo->prepare("SELECT b.*, t.table_number, t.capacity, t.location FROM bookings b JOIN tables t ON b.table_id = t.id WHERE b.user_id = ? ORDER BY b.booking_date, b.booking_time");
$stmt->execute([$_SESSION['user_id']]);
$user_bookings = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>McDonald's - Table Booking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <h1>McDonald's</h1>
            </div>
            <div class="user-info">
                <span>Welcome, <?php echo $_SESSION['username']; ?>!</span>
                <a href="index.php" class="btn-secondary">Home</a>
                <a href="order.php" class="btn-secondary">Order Food</a>
                <a href="logout.php" class="btn-secondary">Logout</a>
            </div>
        </div>
    </header>
    
    <div class="container">
        <h2>Table Booking</h2>
        
        <?php if (isset($success)): ?>
            <div class="success" style="padding: 15px; background-color: #efe; border: 1px solid #9f9; border-radius: 4px; margin-bottom: 15px;">
                <strong>✓ <?php echo $success; ?></strong>
                <div style="margin-top: 15px; display: flex; gap: 10px;">
                    <a href="booking.php" class="btn-primary" style="padding: 10px 20px; text-decoration: none; display: inline-block;">View My Bookings</a>
                    <a href="order.php" class="btn-primary" style="padding: 10px 20px; text-decoration: none; display: inline-block; background-color: #28a745;">Order Food Now</a>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="booking-container">
            <div class="booking-form-section">
                <h3>Book a Table</h3>
                <form method="POST">
                    <div class="form-group">
                        <label for="table_id">Select Table:</label>
                        <select name="table_id" id="table_id" required>
                            <option value="">Choose a table</option>
                            <?php foreach ($available_tables as $table): ?>
                                <option value="<?php echo $table['id']; ?>">
                                    Table <?php echo $table['table_number']; ?> 
                                    (Seats: <?php echo $table['capacity']; ?>, 
                                     <?php echo ucfirst($table['location']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="booking_date">Date:</label>
                        <input type="date" name="booking_date" id="booking_date" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="booking_time">Time:</label>
                        <input type="time" name="booking_time" id="booking_time" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="party_size">Party Size:</label>
                        <input type="number" name="party_size" id="party_size" min="1" max="20" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="special_requests">Special Requests:</label>
                        <textarea name="special_requests" id="special_requests" rows="3" placeholder="Any special requests or notes..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn-primary">Book Table</button>
                </form>
            </div>
            
            <div class="my-bookings-section">
                <h3>My Bookings</h3>
                <p style="color: #666; margin-bottom: 15px;">Once you book a table, <a href="order.php" style="color: #d32f2f; font-weight: bold;">order food here</a> to have it ready when you arrive!</p>
                <?php if (empty($user_bookings)): ?>
                    <p class="empty-cart">You have no bookings yet.</p>
                <?php else: ?>
                    <div class="bookings-list">
                        <?php foreach ($user_bookings as $booking): ?>
                            <div class="booking-item">
                                <div class="booking-header">
                                    <strong>Table <?php echo $booking['table_number']; ?></strong>
                                    <span class="booking-status status-<?php echo $booking['status']; ?>">
                                        <?php echo ucfirst($booking['status']); ?>
                                    </span>
                                </div>
                                <div class="booking-details">
                                    <p><strong>Date:</strong> <?php echo date('M j, Y', strtotime($booking['booking_date'])); ?></p>
                                    <p><strong>Time:</strong> <?php echo date('g:i A', strtotime($booking['booking_time'])); ?></p>
                                    <p><strong>Party Size:</strong> <?php echo $booking['party_size']; ?> people</p>
                                    <p><strong>Location:</strong> <?php echo ucfirst($booking['location']); ?></p>
                                    <?php if ($booking['special_requests']): ?>
                                        <p><strong>Requests:</strong> <?php echo $booking['special_requests']; ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="booking-footer">
                                    <small>Booked on: <?php echo date('M j, Y g:i A', strtotime($booking['created_at'])); ?></small>
                                    <?php if ($booking['status'] == 'pending'): ?>
                                        <button class="btn-secondary" onclick="cancelBooking(<?php echo $booking['id']; ?>)">Cancel</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
        function cancelBooking(bookingId) {
            if (confirm('Are you sure you want to cancel this booking?')) {
                // Create a form to submit the cancel request
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'booking.php';
                
                const actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'action';
                actionInput.value = 'cancel';
                
                const bookingIdInput = document.createElement('input');
                bookingIdInput.type = 'hidden';
                bookingIdInput.name = 'booking_id';
                bookingIdInput.value = bookingId;
                
                form.appendChild(actionInput);
                form.appendChild(bookingIdInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        // Set default time to 1 hour from now
        window.onload = function() {
            const timeInput = document.getElementById('booking_time');
            const now = new Date();
            now.setHours(now.getHours() + 1);
            const hours = now.getHours().toString().padStart(2, '0');
            const minutes = Math.ceil(now.getMinutes() / 15) * 15;
            const formattedMinutes = minutes.toString().padStart(2, '0');
            timeInput.value = `${hours}:${formattedMinutes}`;
        };
    </script>
</body>
</html>