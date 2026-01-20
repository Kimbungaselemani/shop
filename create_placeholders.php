#!/usr/bin/env php
<?php
// Quick image generator - creates simple colored placeholder images
// Run: php create_placeholders.php

$img_dir = 'images/products/';

// Create directory
if (!is_dir($img_dir)) {
    mkdir($img_dir, 0755, true);
    echo "✅ Created directory: $img_dir\n";
}

// Define product colors
$products = [
    ['id' => 1, 'name' => 'Product 1', 'color' => '#3498db'],
    ['id' => 2, 'name' => 'Product 2', 'color' => '#2ecc71'],
    ['id' => 3, 'name' => 'Product 3', 'color' => '#9b59b6'],
    ['id' => 4, 'name' => 'Product 4', 'color' => '#e67e22'],
    ['id' => 5, 'name' => 'Product 5', 'color' => '#e74c3c'],
    ['id' => 6, 'name' => 'Product 6', 'color' => '#34495e'],
    ['id' => 7, 'name' => 'Product 7', 'color' => '#1abc9c'],
    ['id' => 8, 'name' => 'Product 8', 'color' => '#f39c12'],
    ['id' => 9, 'name' => 'Product 9', 'color' => '#c0392b'],
    ['id' => 10, 'name' => 'Product 10', 'color' => '#8e44ad'],
];

// Create placeholder images using SVG (text-based)
foreach ($products as $product) {
    $color = $product['color'];
    $name = $product['name'];
    
    // Create SVG
    $svg = <<<SVG
<?xml version="1.0" encoding="UTF-8"?>
<svg width="600" height="600" xmlns="http://www.w3.org/2000/svg">
    <rect width="600" height="600" fill="$color"/>
    <text x="300" y="250" font-size="48" font-weight="bold" fill="white" text-anchor="middle" font-family="Arial">$name</text>
    <text x="300" y="350" font-size="100" text-anchor="middle">📦</text>
</svg>
SVG;
    
    $filename = 'placeholder' . $product['id'] . '.svg';
    file_put_contents($img_dir . $filename, $svg);
    echo "✅ Created: $filename\n";
}

echo "\n✅ All placeholder images created!\n";
echo "📁 Location: " . realpath($img_dir) . "\n";
?>
