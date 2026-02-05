<?php
require_once 'config.php';

// Update menu item prices from USD to RM (multiply by 4.70)
$stmt = $pdo->prepare("UPDATE menu_items SET price = price * 4.70");
if ($stmt->execute()) {
    echo "Prices converted from USD to RM successfully!\n";
    
    // Display updated prices
    $stmt = $pdo->prepare("SELECT name, price FROM menu_items ORDER BY category, name");
    $stmt->execute();
    $items = $stmt->fetchAll();
    
    echo "\nUpdated Menu Prices (RM):\n";
    echo "========================\n";
    foreach ($items as $item) {
        echo sprintf("%-25s RM %.2f\n", $item['name'], $item['price']);
    }
} else {
    echo "Error updating prices\n";
}
?>