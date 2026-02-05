<?php
$host = 'localhost';
$username = 'root';
$password = '123qwe';

// Connect without database first
$connection = mysqli_connect($host, $username, $password);

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS mcd_order_system";
if (mysqli_query($connection, $sql)) {
    echo "Database created successfully\n";
} else {
    die("Error creating database: " . mysqli_error($connection));
}

// Select database
mysqli_select_db($connection, 'mcd_order_system');

// Create tables
$tables = [
    "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "CREATE TABLE IF NOT EXISTS menu_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL,
        category VARCHAR(50) NOT NULL,
        image_url VARCHAR(255)
    )",
    
    "CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        total_amount DECIMAL(10,2) NOT NULL,
        status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )",
    
    "CREATE TABLE IF NOT EXISTS order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        menu_item_id INT NOT NULL,
        quantity INT NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        FOREIGN KEY (order_id) REFERENCES orders(id),
        FOREIGN KEY (menu_item_id) REFERENCES menu_items(id)
    )"
];

foreach ($tables as $sql) {
    if (mysqli_query($connection, $sql)) {
        echo "Table created successfully\n";
    } else {
        echo "Error creating table: " . mysqli_error($connection) . "\n";
    }
}

// Insert sample menu items
$menu_items = [
    "('Big Mac', 'Two 100% beef patties, special sauce, lettuce, cheese, pickles, onions on a sesame seed bun', 5.99, 'Burgers', 'big_mac.jpg')",
    "('McChicken', 'Crispy chicken fillet with lettuce and mayo on a toasted bun', 4.99, 'Burgers', 'mcchicken.jpg')",
    "('Chicken McNuggets 10pc', 'Tender white meat chicken nuggets', 4.49, 'Chicken', 'nuggets.jpg')",
    "('French Fries', 'World famous fries', 2.99, 'Sides', 'fries.jpg')",
    "('Apple Pie', 'Hot apple pie with flaky crust', 1.99, 'Desserts', 'apple_pie.jpg')",
    "('Coca Cola', 'Refreshing Coca Cola', 1.99, 'Drinks', 'coke.jpg')",
    "('McFlurry', 'Vanilla soft serve with M&M candies', 3.49, 'Desserts', 'mcflurry.jpg')",
    "('Filet-O-Fish', 'Battered fish fillet with tartar sauce on a steamed bun', 4.29, 'Burgers', 'filet_o_fish.jpg')"
];

$insert_sql = "INSERT IGNORE INTO menu_items (name, description, price, category, image_url) VALUES " . implode(',', $menu_items);

if (mysqli_query($connection, $insert_sql)) {
    echo "Sample menu items inserted successfully\n";
} else {
    echo "Error inserting menu items: " . mysqli_error($connection) . "\n";
}

mysqli_close($connection);
echo "Database setup completed!\n";
?>