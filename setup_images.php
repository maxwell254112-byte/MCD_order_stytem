<?php
require_once 'config.php';

// Update menu items with image filenames
$images = [
    'Big Mac' => 'big_mac.jpg',
    'McChicken' => 'mcchicken.jpg',
    'Chicken McNuggets 10pc' => 'nuggets.jpg',
    'French Fries' => 'fries.jpg',
    'Apple Pie' => 'apple_pie.jpg',
    'Coca Cola' => 'coke.jpg',
    'McFlurry' => 'mcflurry.jpg',
    'Filet-O-Fish' => 'filet_o_fish.jpg'
];

foreach ($images as $name => $image) {
    $stmt = $pdo->prepare("UPDATE menu_items SET image_url = ? WHERE name = ?");
    $stmt->execute([$image, $name]);
}

echo "Menu images updated successfully!\n";

// Create simple HTML image placeholders
function createImagePlaceholder($filename, $text) {
    $html = '<div style="width:300px;height:200px;background:#da291c;display:flex;align-items:center;justify-content:center;color:white;font-family:Arial;font-size:24px;font-weight:bold;border-radius:10px;">' . $text . '</div>';
    
    file_put_contents("food_images/$filename", $html);
    echo "Created placeholder: $filename\n";
}

// Create placeholder images
$menu_items = [
    'Big Mac' => 'big_mac.jpg',
    'McChicken' => 'mcchicken.jpg',
    'Chicken McNuggets 10pc' => 'nuggets.jpg',
    'French Fries' => 'fries.jpg',
    'Apple Pie' => 'apple_pie.jpg',
    'Coca Cola' => 'coke.jpg',
    'McFlurry' => 'mcflurry.jpg',
    'Filet-O-Fish' => 'filet_o_fish.jpg'
];

foreach ($menu_items as $name => $filename) {
    createImagePlaceholder($filename, $name);
}

echo "All placeholder images created in food_images folder!\n";
?>