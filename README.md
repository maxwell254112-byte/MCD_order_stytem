# McDonald's Order System

A complete online ordering system for McDonald's with user authentication and menu ordering.

## Features

- User registration and login system
- Menu browsing with categories
- Shopping cart functionality
- Order placement and tracking
- Responsive design with McDonald's branding

## Files Included

- `index.php` - Main entry point (redirects to login)
- `login.php` - User login page
- `register.php` - User registration page
- `order.php` - Main ordering page
- `logout.php` - User logout functionality
- `config.php` - Database configuration
- `database.sql` - Database schema and sample data
- `style.css` - Complete styling
- `images/` - Directory for menu item images

## Setup Instructions

1. **Database Setup:**
   - Create a MySQL database named `mcd_order_system`
   - Execute the SQL commands in `database.sql` to create tables and sample data
   - Update `config.php` with your database credentials if needed

2. **Web Server:**
   - Place all files in your web server directory (XAMPP/htdocs, WAMP/www, etc.)
   - Access via `http://localhost/mcd_order_stytem/`

3. **Default Credentials:**
   - Register a new account or modify the database directly
   - Sample menu items are pre-loaded

## Database Structure

- **users** - User accounts with authentication
- **menu_items** - Menu items with categories and pricing
- **orders** - Customer orders with status tracking
- **order_items** - Individual items within each order

## Menu Categories

- Burgers (Big Mac, McChicken, Filet-O-Fish)
- Chicken (Chicken McNuggets)
- Sides (French Fries)
- Desserts (Apple Pie, McFlurry)
- Drinks (Coca Cola)

## Features

- Real-time cart updates
- Quantity adjustment in cart
- Order total calculation
- User session management
- Order history tracking
- Mobile-responsive design

## Requirements

- PHP 7.0 or higher
- MySQL 5.6 or higher
- Web server (Apache/Nginx)

## Customization

- Add more menu items in the `menu_items` table
- Modify CSS colors in `style.css` (currently using McDonald's red: #da291c)
- Add images to the `images/` folder and update the `image_url` field in menu_items