CREATE DATABASE IF NOT EXISTS mcd_order_system;
USE mcd_order_system;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(50) NOT NULL,
    image_url VARCHAR(255)
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    guest_token VARCHAR(64),
    guest_name VARCHAR(150),
    guest_email VARCHAR(200),
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id)
);

INSERT INTO menu_items (name, description, price, category, image_url) VALUES
('Big Mac', 'Two 100% beef patties, special sauce, lettuce, cheese, pickles, onions on a sesame seed bun', 5.99, 'Burgers', 'big_mac.jpg'),
('McChicken', 'Crispy chicken fillet with lettuce and mayo on a toasted bun', 4.99, 'Burgers', 'mcchicken.jpg'),
('Chicken McNuggets 10pc', 'Tender white meat chicken nuggets', 4.49, 'Chicken', 'nuggets.jpg'),
('French Fries', 'World famous fries', 2.99, 'Sides', 'fries.jpg'),
('Apple Pie', 'Hot apple pie with flaky crust', 1.99, 'Desserts', 'apple_pie.jpg'),
('Coca Cola', 'Refreshing Coca Cola', 1.99, 'Drinks', 'coke.jpg'),
('McFlurry', 'Vanilla soft serve with M&M candies', 3.49, 'Desserts', 'mcflurry.jpg'),
('Filet-O-Fish', 'Battered fish fillet with tartar sauce on a steamed bun', 4.29, 'Burgers', 'filet_o_fish.jpg');