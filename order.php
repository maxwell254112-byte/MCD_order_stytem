<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get menu items
$stmt = $pdo->prepare("SELECT * FROM menu_items ORDER BY category, name");
$stmt->execute();
$menu_items = $stmt->fetchAll();

// Handle order submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $cart = json_decode($_POST['cart'], true);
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
    
    $success = "Order placed successfully! Order ID: " . $order_id;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>McDonald's - Order Online</title>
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
                <a href="booking.php" class="btn-secondary">Book Table</a>
                <a href="logout.php" class="btn-secondary">Logout</a>
            </div>
        </div>
    </header>
    
    <div class="container">
        <h2>Order Online</h2>
        
        <?php if (isset($success)): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <div class="order-container">
            <div class="menu-section">
                <h3>Menu Items</h3>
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
                                            <img src="food_images/<?php echo $item['image_url']; ?>" alt="<?php echo $item['name']; ?>" class="food-image">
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
            const orderForm = document.getElementById('order-form');
            const cartInput = document.getElementById('cart-input');
            
            if (cart.length === 0) {
                cartItems.innerHTML = '<p class="empty-cart">Your cart is empty</p>';
                totalElement.textContent = '0.00';
                checkoutBtn.style.display = 'none';
                orderForm.style.display = 'none';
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
    </script>
</body>
</html>