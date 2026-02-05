<?php
// Create simple SVG-based food image placeholders
function createFoodImage($filename, $foodName, $primaryColor = "#da291c") {
    $svg = '<?xml version="1.0" encoding="UTF-8"?>
<svg width="300" height="200" xmlns="http://www.w3.org/2000/svg">
    <rect width="300" height="200" fill="' . $primaryColor . '"/>
    <rect x="20" y="20" width="260" height="160" fill="#f0f0f0" rx="10"/>
    <circle cx="150" cy="100" r="40" fill="#ffb300"/>
    <circle cx="130" cy="85" r="8" fill="#333"/>
    <circle cx="170" cy="85" r="8" fill="#333"/>
    <path d="M 120 120 Q 150 140 180 120" stroke="#333" stroke-width="3" fill="none"/>
    <text x="150" y="180" font-family="Arial" font-size="16" font-weight="bold" fill="#333" text-anchor="middle">' . $foodName . '</text>
</svg>';
    
    file_put_contents("food_images/$filename", $svg);
    echo "Created food image: $filename\n";
}

// Create food images
$foods = [
    ['big_mac.jpg', 'Big Mac'],
    ['mcchicken.jpg', 'McChicken'],
    ['nuggets.jpg', 'Nuggets'],
    ['fries.jpg', 'French Fries'],
    ['apple_pie.jpg', 'Apple Pie'],
    ['coke.jpg', 'Coca Cola'],
    ['mcflurry.jpg', 'McFlurry'],
    ['filet_o_fish.jpg', 'Filet-O-Fish']
];

foreach ($foods as $food) {
    createFoodImage($food[0], $food[1]);
}

echo "\nAll food images created! Check the food_images folder.\n";
echo "Refresh your order page to see the new food photos.\n";
?>