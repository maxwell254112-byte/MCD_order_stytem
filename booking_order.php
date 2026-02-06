<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Handle combined booking and order submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Handle booking
    if (isset($_POST['book_table'])) {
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
            
            $booking_success = "Table booked successfully!";
        } else {
            $booking_error = "Selected table is not available. Please choose another table.";
        }
    }
    
    // Handle order placement
    if (isset($_POST['place_order'])) {
        $cart = json_decode($_POST['cart'], true);
        if (!empty($cart)) {
            $total = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }
            
            // Create order
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount) VALUES (?, ?)");
            $stmt->execute([$_SESSION['user_id'], $total]);
            $order_id = $pdo->lastInsertId();
            
            // Add order items
            foreach ($cart as $item) {
                $stmt = $pdo->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)");
                $stmt->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
            }
            
            $order_success = "Order placed successfully! Order ID: " . $order_id;
        }
    }
}

// Get available tables
$stmt = $pdo->prepare("SELECT * FROM tables WHERE status = 'available' ORDER BY capacity, table_number");
$stmt->execute();
$available_tables = $stmt->fetchAll();

// Get menu items
$stmt = $pdo->prepare("SELECT * FROM menu_items ORDER BY category, name");
$stmt->execute();
$menu_items = $stmt->fetchAll();

// Get user's bookings
$stmt = $pdo->prepare("SELECT b.*, t.table_number, t.capacity, t.location FROM bookings b JOIN tables t ON b.table_id = t.id WHERE b.user_id = ? ORDER BY b.booking_date, b.booking_time");
$stmt->execute([$_SESSION['user_id']]);
$user_bookings = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>McDonald's - Book Table & Order</title>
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
                <a href="order.php" class="btn-secondary">Order Only</a>
                <a href="order_history.php" class="btn-secondary">Order History</a>
                <a href="logout.php" class="btn-secondary">Logout</a>
            </div>
        </div>
    </header>
    
    <div class="container">
        <h2>Book Table & Order Food</h2>
        
        <?php if (isset($booking_success)): ?>
            <div class="success"><?php echo $booking_success; ?></div>
        <?php endif; ?>
        
        <?php if (isset($booking_error)): ?>
            <div class="error"><?php echo $booking_error; ?></div>
        <?php endif; ?>
        
        <?php if (isset($order_success)): ?>
            <div class="success"><?php echo $order_success; ?></div>
        <?php endif; ?>
        
        <div class="booking-order-container">
            <!-- Booking Section -->
            <div class="booking-section">
                <h3>Book Your Table</h3>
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
                    
                    <button type="submit" name="book_table" class="btn-primary">Book Table</button>
                </form>
                
                <!-- My Bookings -->
                <div class="my-bookings-section">
                    <h4>My Bookings</h4>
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
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Menu Section -->
            <div class="menu-section">
                <h3>Order Food</h3>
                <div class="categories">
                    <?php
                    $categories = [];
                    foreach ($menu_items as $item) {
                        $categories[$item['category']][] = $item;
                    }
                    
                    foreach ($categories as $category => $items):
                    ?>
                        <div class="category">
                            <h4><?php echo $category; ?></h4>
                            <div class="items-grid">
                                <?php foreach ($items as $item): ?>
                                    <div class="menu-item" data-id="<?php echo $item['id']; ?>" data-name="<?php echo $item['name']; ?>" data-price="<?php echo $item['price']; ?>">
                                        <div class="item-image">
                                            <img src="food_images/<?php echo $item['image_url']; ?>" alt="<?php echo $item['name']; ?>">
                                        </div>
                                        <div class="item-info">
                                            <h5><?php echo $item['name']; ?></h5>
                                            <p><?php echo $item['description']; ?></p>
                                            <div class="price">RM <?php echo number_format($item['price'], 2); ?></div>
                                            <button class="btn-add" onclick="addToCart(<?php echo $item['id']; ?>, '<?php echo $item['name']; ?>', <?php echo $item['price']; ?>)">Add to Cart</button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Cart Section -->
            <div class="cart-section">
                <h3>Your Cart</h3>
                <div id="cart-items">
                    <p class="empty-cart">Your cart is empty</p>
                </div>
                <div class="cart-total">
                    <strong>Total: RM <span id="total-amount">0.00</span></strong>
                </div>
                <form id="order-form" method="POST" style="display: none;">
                    <input type="hidden" name="cart" id="cart-input">
                    <input type="hidden" name="place_order" value="1">
                    <button type="submit" class="btn-primary">Place Order</button>
                </form>
                <button id="checkout-btn" class="btn-primary" style="display: none;" onclick="proceedToCheckout()">Checkout</button>
            </div>
        </div>
    </div>
    
    <script>
        let cart = [];
        
        function addToCart(id, name, price) {
            const existingItem = cart.find(item => item.id == id);
            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push({id: id, name: name, price: price, quantity: 1});
            }
            updateCart();
        }
        
        function removeFromCart(id) {
            cart = cart.filter(item => item.id != id);
            updateCart();
        }
        
        function updateQuantity(id, quantity) {
            const item = cart.find(item => item.id == id);
            if (item) {
                item.quantity = parseInt(quantity);
                if (item.quantity <= 0) {
                    removeFromCart(id);
                } else {
                    updateCart();
                }
            }
        }
        
        function updateCart() {
            const cartItems = document.getElementById('cart-items');
            const totalElement = document.getElementById('total-amount');
            const checkoutBtn = document.getElementById('checkout-btn');
            const cartInput = document.getElementById('cart-input');
            
            if (cart.length === 0) {
                cartItems.innerHTML = '<p class="empty-cart">Your cart is empty</p>';
                totalElement.textContent = '0.00';
                checkoutBtn.style.display = 'none';
                document.getElementById('order-form').style.display = 'none';
                return;
            }
            
            let total = 0;
            let html = '<div class="cart-items-list">';
            
            cart.forEach(item => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                html += `
                    <div class="cart-item">
                        <div class="item-name">${item.name}</div>
                        <div class="item-controls">
                            <button onclick="updateQuantity(${item.id}, ${item.quantity - 1})">-</button>
                            <input type="number" value="${item.quantity}" min="1" onchange="updateQuantity(${item.id}, this.value)">
                            <button onclick="updateQuantity(${item.id}, ${item.quantity + 1})">+</button>
                        </div>
                        <div class="item-price">RM ${itemTotal.toFixed(2)}</div>
                        <button class="remove-btn" onclick="removeFromCart(${item.id})">✕</button>
                    </div>
                `;
            });
            
            html += '</div>';
            cartItems.innerHTML = html;
            totalElement.textContent = total.toFixed(2);
            checkoutBtn.style.display = 'block';
            cartInput.value = JSON.stringify(cart);
        }
        
        function proceedToCheckout() {
            document.getElementById('order-form').style.display = 'block';
            document.getElementById('checkout-btn').style.display = 'none';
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

<!DOCTYPE html>
<html>
<head>
    <title>McDonald's - Book Table & Order</title>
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
                <a href="order.php" class="btn-secondary">Order Only</a>
                <a href="order_history.php" class="btn-secondary">Order History</a>
                <a href="logout.php" class="btn-secondary">Logout</a>
            </div>
        </div>
    </header>
    
    <div class="container">
        <h2>Book Table & Order Food</h2>
        
        <?php if (isset($booking_success)): ?>
            <div class="success"><?php echo $booking_success; ?></div>
        <?php endif; ?>
        
        <?php if (isset($booking_error)): ?>
            <div class="error"><?php echo $booking_error; ?></div>
        <?php endif; ?>
        
        <?php if (isset($order_success)): ?>
            <div class="success"><?php echo $order_success; ?></div>
        <?php endif; ?>
        
        <div class="booking-order-container">
            <!-- Booking Section -->
            <div class="booking-section">
                <h3>Book Your Table</h3>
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
                    
                    <button type="submit" name="book_table" class="btn-primary">Book Table</button>
                </form>
                
                <!-- My Bookings -->
                <div class="my-bookings-section">
                    <h4>My Bookings</h4>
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
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Menu Section -->
            <div class="menu-section">
                <h3>Order Food</h3>
                <div class="categories">
                    <?php
                    $categories = [];
                    foreach ($menu_items as $item) {
                        $categories[$item['category']][] = $item;
                    }
                    
                    foreach ($categories as $category => $items):
                    ?>
                        <div class="category">
                            <h4><?php echo $category; ?></h4>
                            <div class="items-grid">
                                <?php foreach ($items as $item): ?>
                                    <div class="menu-item" data-id="<?php echo $item['id']; ?>" data-name="<?php echo $item['name']; ?>" data-price="<?php echo $item['price']; ?>">
                                        <div class="item-image">
                                            <img src="food_images/<?php echo $item['image_url']; ?>" alt="<?php echo $item['name']; ?>">
                                        </div>
                                        <div class="item-info">
                                            <h5><?php echo $item['name']; ?></h5>
                                            <p><?php echo $item['description']; ?></p>
                                            <div class="price">RM <?php echo number_format($item['price'], 2); ?></div>
                                            <button class="btn-add" onclick="addToCart(<?php echo $item['id']; ?>, '<?php echo $item['name']; ?>', <?php echo $item['price']; ?>)">Add to Cart</button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Cart Section -->
            <div class="cart-section">
                <h3>Your Cart</h3>
                <div id="cart-items">
                    <p class="empty-cart">Your cart is empty</p>
                </div>
                <div class="cart-total">
                    <strong>Total: RM <span id="total-amount">0.00</span></strong>
                </div>
                <form id="order-form" method="POST" style="display: none;">
                    <input type="hidden" name="cart" id="cart-input">
                    <input type="hidden" name="place_order" value="1">
                    <button type="submit" class="btn-primary">Place Order</button>
                </form>
                <button id="checkout-btn" class="btn-primary" style="display: none;" onclick="proceedToCheckout()">Checkout</button>
            </div>
        </div>
    </div>
    
    <script>
        let cart = [];
        
        function addToCart(id, name, price) {
            const existingItem = cart.find(item => item.id == id);
            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push({id: id, name: name, price: price, quantity: 1});
            }
            updateCart();
        }
        
        function removeFromCart(id) {
            cart = cart.filter(item => item.id != id);
            updateCart();
        }
        
        function updateQuantity(id, quantity) {
            const item = cart.find(item => item.id == id);
            if (item) {
                item.quantity = parseInt(quantity);
                if (item.quantity <= 0) {
                    removeFromCart(id);
                } else {
                    updateCart();
                }
            }
        }
        
        function updateCart() {
            const cartItems = document.getElementById('cart-items');
            const totalElement = document.getElementById('total-amount');
            const checkoutBtn = document.getElementById('checkout-btn');
            const cartInput = document.getElementById('cart-input');
            
            if (cart.length === 0) {
                cartItems.innerHTML = '<p class="empty-cart">Your cart is empty</p>';
                totalElement.textContent = '0.00';
                checkoutBtn.style.display = 'none';
                document.getElementById('order-form').style.display = 'none';
                return;
            }
            
            let total = 0;
            let html = '<div class="cart-items-list">';
            
            cart.forEach(item => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                html += `
                    <div class="cart-item">
                        <div class="item-name">\${item.name}</div>
                        <div class="item-controls">
                            <button onclick="updateQuantity(\${item.id}, \${item.quantity - 1})">-</button>
                            <input type="number" value="\${item.quantity}" min="1" onchange="updateQuantity(\${item.id}, this.value)">
                            <button onclick="updateQuantity(\${item.id}, \${item.quantity + 1})">+</button>
                        </div>
                        <div class="item-price">RM \${itemTotal.toFixed(2)}</div>
                        <button class="remove-btn" onclick="removeFromCart(\${item.id})">✕</button>
                    </div>
                `;
            });
            
            html += '</div>';
            cartItems.innerHTML = html;
            totalElement.textContent = total.toFixed(2);
            checkoutBtn.style.display = 'block';
            cartInput.value = JSON.stringify(cart);
        }
        
        function proceedToCheckout() {
            document.getElementById('order-form').style.display = 'block';
            document.getElementById('checkout-btn').style.display = 'none';
        }
        
        // Set default time to 1 hour from now
        window.onload = function() {
            const timeInput = document.getElementById('booking_time');
            const now = new Date();
            now.setHours(now.getHours() + 1);
            const hours = now.getHours().toString().padStart(2, '0');
            const minutes = Math.ceil(now.getMinutes() / 15) * 15;
            const formattedMinutes = minutes.toString().padStart(2, '0');
            timeInput.value = `\${hours}:\${formattedMinutes}`;
        };
    </script>
</body>
</html>
