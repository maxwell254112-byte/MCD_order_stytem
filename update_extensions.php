<?php
require_once 'config.php';

$stmt = $pdo->prepare("UPDATE menu_items SET image_url = REPLACE(image_url, '.jpg', '.svg')");
$stmt->execute();
echo "Image extensions updated to SVG\n";
?>