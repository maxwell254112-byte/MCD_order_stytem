<?php
function createBetterFoodImage($filename, $foodName, $type) {
    $svg = '';
    
    switch($type) {
        case 'burger':
            $svg = '<?xml version="1.0" encoding="UTF-8"?>
<svg width="300" height="200" xmlns="http://www.w3.org/2000/svg">
    <rect width="300" height="200" fill="#f5f5f5"/>
    <!-- Bun Top -->
    <ellipse cx="150" cy="60" rx="80" ry="25" fill="#e6bc50"/>
    <ellipse cx="150" cy="60" rx="80" ry="25" fill="#d4a849" opacity="0.7"/>
    <!-- Lettuce -->
    <path d="M 90 85 Q 120 75 150 80 Q 180 75 210 85 L 210 95 Q 180 90 150 95 Q 120 90 90 95 Z" fill="#4ade80"/>
    <!-- Cheese -->
    <path d="M 100 95 Q 125 90 150 95 Q 175 90 200 95 L 200 105 Q 175 100 150 105 Q 125 100 100 105 Z" fill="#ffdb58"/>
    <!-- Patty -->
    <ellipse cx="150" cy="110" rx="70" ry="15" fill="#5d4037"/>
    <!-- Bun Bottom -->
    <ellipse cx="150" cy="125" rx="80" ry="25" fill="#e6bc50"/>
    <ellipse cx="150" cy="125" rx="80" ry="25" fill="#d4a849" opacity="0.7"/>
    <!-- Seeds -->
    <circle cx="120" cy="55" r="2" fill="#f0d0a0"/>
    <circle cx="140" cy="50" r="1.5" fill="#f0d0a0"/>
    <circle cx="170" cy="58" r="2" fill="#f0d0a0"/>
    <circle cx="185" cy="52" r="1.5" fill="#f0d0a0"/>
    <text x="150" y="170" font-family="Arial" font-size="16" font-weight="bold" fill="#333" text-anchor="middle">' . $foodName . '</text>
</svg>';
            break;
            
        case 'chicken':
            $svg = '<?xml version="1.0" encoding="UTF-8"?>
<svg width="300" height="200" xmlns="http://www.w3.org/2000/svg">
    <rect width="300" height="200" fill="#f5f5f5"/>
    <!-- Bun Top -->
    <ellipse cx="150" cy="65" rx="80" ry="20" fill="#e6bc50"/>
    <!-- Lettuce -->
    <path d="M 100 90 Q 125 80 150 85 Q 175 80 200 90 L 200 100 Q 175 95 150 100 Q 125 95 100 100 Z" fill="#4ade80"/>
    <!-- Chicken Patty -->
    <ellipse cx="150" cy="105" rx="75" ry="18" fill="#f0c060"/>
    <ellipse cx="150" cy="105" rx="75" ry="18" fill="#e0b050" opacity="0.6"/>
    <!-- Bun Bottom -->
    <ellipse cx="150" cy="125" rx="80" ry="20" fill="#e6bc50"/>
    <!-- Seeds -->
    <circle cx="130" cy="60" r="1.5" fill="#f0d0a0"/>
    <circle cx="160" cy="62" r="1.5" fill="#f0d0a0"/>
    <text x="150" y="170" font-family="Arial" font-size="16" font-weight="bold" fill="#333" text-anchor="middle">' . $foodName . '</text>
</svg>';
            break;
            
        case 'nuggets':
            $svg = '<?xml version="1.0" encoding="UTF-8"?>
<svg width="300" height="200" xmlns="http://www.w3.org/2000/svg">
    <rect width="300" height="200" fill="#f5f5f5"/>
    <!-- Plate -->
    <ellipse cx="150" cy="130" rx="90" ry="30" fill="#e2e8f0"/>
    <ellipse cx="150" cy="135" rx="90" ry="30" fill="#cbd5e1" opacity="0.5"/>
    <!-- Nuggets -->
    <rect x="110" y="90" width="25" height="15" rx="5" fill="#e5983d"/>
    <rect x="140" y="95" width="22" height="13" rx="4" fill="#e5983d"/>
    <rect x="170" y="92" width="20" height="16" rx="5" fill="#e5983d"/>
    <rect x="125" y="110" width="24" height="14" rx="4" fill="#e5983d"/>
    <rect x="155" y="112" width="23" height="15" rx="5" fill="#e5983d"/>
    <!-- Highlights -->
    <rect x="112" y="92" width="8" height="3" rx="1" fill="#f0c070"/>
    <rect x="142" y="97" width="7" height="2" rx="1" fill="#f0c070"/>
    <text x="150" y="170" font-family="Arial" font-size="16" font-weight="bold" fill="#333" text-anchor="middle">' . $foodName . '</text>
</svg>';
            break;
            
        case 'fries':
            $svg = '<?xml version="1.0" encoding="UTF-8"?>
<svg width="300" height="200" xmlns="http://www.w3.org/2000/svg">
    <rect width="300" height="200" fill="#f5f5f5"/>
    <!-- Paper Container -->
    <path d="M 100 60 L 200 60 L 210 140 L 90 140 Z" fill="#f1f5f9"/>
    <path d="M 100 60 L 200 60 L 210 140 L 90 140 Z" fill="#e2e8f0" opacity="0.5"/>
    <!-- Fries -->
    <rect x="110" y="70" width="8" height="50" rx="2" fill="#f0c040"/>
    <rect x="125" y="65" width="7" height="55" rx="2" fill="#f0c040"/>
    <rect x="140" y="75" width="9" height="45" rx="2" fill="#f0c040"/>
    <rect x="155" y="68" width="8" height="52" rx="2" fill="#f0c040"/>
    <rect x="170" y="72" width="7" height="48" rx="2" fill="#f0c040"/>
    <rect x="185" y="78" width="6" height="42" rx="2" fill="#f0c040"/>
    <!-- Salt -->
    <circle cx="130" cy="80" r="1" fill="#ffffff"/>
    <circle cx="160" cy="85" r="1" fill="#ffffff"/>
    <circle cx="180" cy="90" r="1" fill="#ffffff"/>
    <text x="150" y="170" font-family="Arial" font-size="16" font-weight="bold" fill="#333" text-anchor="middle">' . $foodName . '</text>
</svg>';
            break;
            
        case 'pie':
            $svg = '<?xml version="1.0" encoding="UTF-8"?>
<svg width="300" height="200" xmlns="http://www.w3.org/2000/svg">
    <rect width="300" height="200" fill="#f5f5f5"/>
    <!-- Plate -->
    <ellipse cx="150" cy="120" rx="70" ry="25" fill="#e2e8f0"/>
    <!-- Pie Crust -->
    <ellipse cx="150" cy="110" rx="50" ry="20" fill="#e6bc50"/>
    <ellipse cx="150" cy="110" rx="50" ry="20" fill="#d4a849" opacity="0.6"/>
    <!-- Apple Filling -->
    <circle cx="135" cy="105" r="8" fill="#ff6b35"/>
    <circle cx="150" cy="100" r="10" fill="#ff6b35"/>
    <circle cx="165" cy="105" r="7" fill="#ff6b35"/>
    <circle cx="145" cy="115" r="6" fill="#ff6b35"/>
    <circle cx="155" cy="115" r="7" fill="#ff6b35"/>
    <!-- Crust Details -->
    <path d="M 110 110 Q 130 95 150 100 Q 170 95 190 110" stroke="#d4a849" stroke-width="2" fill="none"/>
    <text x="150" y="170" font-family="Arial" font-size="16" font-weight="bold" fill="#333" text-anchor="middle">' . $foodName . '</text>
</svg>';
            break;
            
        case 'drink':
            $svg = '<?xml version="1.0" encoding="UTF-8"?>
<svg width="300" height="200" xmlns="http://www.w3.org/2000/svg">
    <rect width="300" height="200" fill="#f5f5f5"/>
    <!-- Cup -->
    <path d="M 120 60 L 180 60 L 190 130 L 110 130 Z" fill="#1e40af"/>
    <path d="M 120 60 L 180 60 L 190 130 L 110 130 Z" fill="#1d4ed8" opacity="0.7"/>
    <!-- Liquid -->
    <path d="M 125 70 L 175 70 L 183 120 L 117 120 Z" fill="#93c5fd"/>
    <!-- Bubbles -->
    <circle cx="140" cy="90" r="3" fill="#bfdbfe"/>
    <circle cx="160" cy="95" r="2" fill="#bfdbfe"/>
    <circle cx="150" cy="105" r="2" fill="#bfdbfe"/>
    <!-- Lid -->
    <ellipse cx="150" cy="60" rx="40" ry="8" fill="#64748b"/>
    <!-- Straw -->
    <rect x="175" y="40" width="4" height="25" rx="2" fill="#f1f5f9" transform="rotate(15 177 52)"/>
    <text x="150" y="170" font-family="Arial" font-size="16" font-weight="bold" fill="#333" text-anchor="middle">' . $foodName . '</text>
</svg>';
            break;
            
        case 'mcflurry':
            $svg = '<?xml version="1.0" encoding="UTF-8"?>
<svg width="300" height="200" xmlns="http://www.w3.org/2000/svg">
    <rect width="300" height="200" fill="#f5f5f5"/>
    <!-- Cup -->
    <path d="M 120 70 L 180 70 L 190 140 L 110 140 Z" fill="#dbeafe"/>
    <!-- Ice Cream -->
    <path d="M 125 80 L 175 80 L 183 130 L 117 130 Z" fill="#f0f9ff"/>
    <path d="M 125 80 L 175 80 L 183 130 L 117 130 Z" fill="#e0f2fe" opacity="0.7"/>
    <!-- M&Ms -->
    <circle cx="140" cy="100" r="5" fill="#ef4444"/>
    <circle cx="160" cy="105" r="4" fill="#f59e0b"/>
    <circle cx="150" cy="115" r="5" fill="#10b981"/>
    <circle cx="135" cy="110" r="4" fill="#8b5cf6"/>
    <circle cx="165" cy="118" r="3" fill="#ec4899"/>
    <!-- Lid -->
    <ellipse cx="150" cy="70" rx="35" ry="6" fill="#64748b"/>
    <text x="150" y="170" font-family="Arial" font-size="16" font-weight="bold" fill="#333" text-anchor="middle">' . $foodName . '</text>
</svg>';
            break;
            
        case 'fish':
            $svg = '<?xml version="1.0" encoding="UTF-8"?>
<svg width="300" height="200" xmlns="http://www.w3.org/2000/svg">
    <rect width="300" height="200" fill="#f5f5f5"/>
    <!-- Bun Top -->
    <ellipse cx="150" cy="65" rx="80" ry="20" fill="#e6bc50"/>
    <!-- Tartar Sauce -->
    <path d="M 110 85 Q 130 75 150 80 Q 170 75 190 85 L 190 95 Q 170 90 150 95 Q 130 90 110 95 Z" fill="#f8fafc"/>
    <circle cx="130" cy="90" r="2" fill="#94a3b8"/>
    <circle cx="160" cy="88" r="1.5" fill="#94a3b8"/>
    <!-- Fish Patty -->
    <ellipse cx="150" cy="105" rx="75" ry="15" fill="#f0c060"/>
    <ellipse cx="150" cy="105" rx="75" ry="15" fill="#e0b050" opacity="0.6"/>
    <!-- Bun Bottom -->
    <ellipse cx="150" cy="125" rx="80" ry="20" fill="#e6bc50"/>
    <text x="150" y="170" font-family="Arial" font-size="16" font-weight="bold" fill="#333" text-anchor="middle">' . $foodName . '</text>
</svg>';
            break;
    }
    
    file_put_contents("food_images/$filename", $svg);
    echo "Created: $filename\n";
}

// Create all food images
$foods = [
    ['big_mac.svg', 'Big Mac', 'burger'],
    ['mcchicken.svg', 'McChicken', 'chicken'],
    ['nuggets.svg', 'Chicken Nuggets', 'nuggets'],
    ['fries.svg', 'French Fries', 'fries'],
    ['apple_pie.svg', 'Apple Pie', 'pie'],
    ['coke.svg', 'Coca Cola', 'drink'],
    ['mcflurry.svg', 'McFlurry', 'mcflurry'],
    ['filet_o_fish.svg', 'Filet-O-Fish', 'fish']
];

foreach ($foods as $food) {
    createBetterFoodImage($food[0], $food[1], $food[2]);
}

echo "\nAll improved food images created!\n";
?>