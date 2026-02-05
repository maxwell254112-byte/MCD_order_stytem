<?php
// This script helps you set up real food photos
// Place your actual food JPG images in the food_images folder with these exact names:

$required_images = [
    'big_mac.jpg',
    'mcchicken.jpg', 
    'nuggets.jpg',
    'fries.jpg',
    'apple_pie.jpg',
    'coke.jpg',
    'mcflurry.jpg',
    'filet_o_fish.jpg'
];

echo "=== McDonald's Food Photo Setup ===\n\n";
echo "To add real food photos:\n";
echo "1. Find high-quality food images for each item\n";
echo "2. Save them as JPG files with these exact names:\n\n";

foreach ($required_images as $image) {
    echo "   - $image\n";
}

echo "\n3. Place all images in the 'food_images' folder\n";
echo "4. Recommended size: 300x200 pixels\n";
echo "5. Refresh the order page to see the images\n\n";

// Check if images exist
echo "Current images in folder:\n";
$existing_images = glob("food_images/*.jpg");
if (empty($existing_images)) {
    echo "No images found. Please add the required JPG files.\n";
} else {
    foreach ($existing_images as $image) {
        echo "✓ " . basename($image) . "\n";
    }
}

echo "\n=== Sample Image Sources ===\n";
echo "- McDonald's official website\n";
echo "- Food photography websites\n";
echo "- Stock photo sites (Unsplash, Pexels)\n";
echo "- Take your own photos!\n";
?>