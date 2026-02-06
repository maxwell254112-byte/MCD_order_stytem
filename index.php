<?php
session_start();
require_once 'config.php';

// Get menu preview items
$stmt = $pdo->prepare("SELECT * FROM menu_items ORDER BY RAND() LIMIT 4");
$stmt->execute();
$menu_preview = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>McDonald's Malaysia</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <h1>McDonald's</h1>
            </div>
            <div class="nav-menu">
                <a href="index.php" class="nav-link active">Home</a>
                <a href="#menu" class="nav-link">Menu</a>
                <a href="order.php" class="nav-link">Order Online</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="booking.php" class="nav-link">Book Table</a>
                    <a href="order_history.php" class="nav-link">Order History</a>
                    <span class="user-welcome">Hi, <?php echo $_SESSION['username']; ?>!</span>
                    <a href="logout.php" class="btn btn-outline">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-primary">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Banner -->
    <section class="hero">
        <div class="hero-container">
            <div class="hero-content">
                <h1>I'm Lovin' It</h1>
                <p>Malaysia's Favorite Fast Food Destination</p>
                <div class="hero-actions">
                    <a href="order.php" class="btn btn-primary btn-large">Order Now</a>
                    <a href="#menu" class="btn btn-secondary btn-large">View Menu</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Highlights -->
    <section id="menu" class="menu-section">
        <div class="container">
            <h2>Featured Items</h2>
            <p style="text-align: center; color: #666; margin-bottom: 20px;">👤 Want to order? <strong>No account needed!</strong> Just click "Order Now" above to get started.</p>
            <div class="menu-grid">
                <?php foreach ($menu_preview as $item): ?>
                        <a href="order.php?item=<?php echo $item['id']; ?>" class="menu-card">
                        <div class="menu-image">
                            <img src="food_images/<?php echo $item['image_url']; ?>" alt="<?php echo $item['name']; ?>">
                        </div>
                        <div class="menu-info">
                            <h3><?php echo $item['name']; ?></h3>
                            <p><?php echo $item['description']; ?></p>
                            <div class="menu-price">RM <?php echo number_format($item['price'], 2); ?></div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="text-center">
                <a href="order.php" class="btn btn-primary">See Full Menu</a>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section class="services">
        <div class="container">
            <h2>Our Services</h2>
            <div class="services-grid">
                <a href="order.php?service=delivery" class="service-card service-link">
                    <div class="service-icon">🚗</div>
                    <h3>Delivery</h3>
                    <p>Fast home delivery</p>
                    <span class="service-arrow">→</span>
                </a>
                <a href="booking.php" class="service-card service-link">
                    <div class="service-icon">🍽️</div>
                    <h3>Dine In</h3>
                    <p>Book a table & enjoy</p>
                    <span class="service-arrow">→</span>
                </a>
                <a href="order.php?service=online" class="service-card service-link">
                    <div class="service-icon">📱</div>
                    <h3>Online Ordering</h3>
                    <p>Easy & convenient</p>
                    <span class="service-arrow">→</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <h2>McDonald's Malaysia</h2>
                    <p>Serving happiness since 1955</p>
                </div>
                <div class="footer-links">
                    <h4>Quick Links</h4>
                    <a href="index.php">Home</a>
                    <a href="order.php">Order Online</a>
                    <a href="booking.php">Table Booking</a>
                    <a href="order_history.php">Order History</a>
                    <a href="login.php">Login</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 McDonald's Corporation. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>