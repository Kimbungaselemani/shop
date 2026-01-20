<?php
// Generate placeholder images for products
// Run this once to create placeholder images

$img_dir = 'images/products/';

// Create directory if not exists
if (!is_dir($img_dir)) {
    mkdir($img_dir, 0755, true);
}

// Color schemes for different products
$colors = [
    ['name' => 'Blue', 'r' => 52, 'g' => 152, 'b' => 219],
    ['name' => 'Green', 'r' => 46, 'g' => 204, 'b' => 113],
    ['name' => 'Purple', 'r' => 155, 'g' => 89, 'b' => 182],
    ['name' => 'Orange', 'r' => 230, 'g' => 126, 'b' => 34],
    ['name' => 'Red', 'r' => 231, 'g' => 76, 'b' => 60],
    ['name' => 'Gray', 'r' => 52, 'g' => 73, 'b' => 94],
    ['name' => 'Teal', 'r' => 26, 'g' => 188, 'b' => 156],
    ['name' => 'Yellow', 'r' => 241, 'g' => 196, 'b' => 15],
    ['name' => 'Pink', 'r' => 233, 'g' => 30, 'b' => 99],
    ['name' => 'Indigo', 'r' => 63, 'g' => 81, 'b' => 181],
];

// Create 10 placeholder images
for ($i = 1; $i <= 10; $i++) {
    // Create image
    $image = imagecreatetruecolor(600, 600);
    
    // Get color
    $color_info = $colors[$i - 1];
    $bg_color = imagecolorallocate($image, $color_info['r'], $color_info['g'], $color_info['b']);
    $text_color = imagecolorallocate($image, 255, 255, 255);
    
    // Fill background
    imagefilledrectangle($image, 0, 0, 600, 600, $bg_color);
    
    // Add text
    $text = "Product #" . $i;
    $box = imagettfbbox(50, 0, __DIR__ . '/fonts/arial.ttf', $text);
    $text_width = $box[2] - $box[0];
    $x = (600 - $text_width) / 2;
    $y = 280;
    
    // Fallback if no font file
    $font = 5;
    $text_width = strlen($text) * imagefontwidth($font);
    $x = (600 - $text_width) / 2;
    imagestring($image, $font, $x, 200, $text, $text_color);
    imagestring($image, $font, 250, 350, '📦', $text_color);
    
    // Save image
    $filename = 'placeholder' . $i . '.png';
    imagepng($image, $img_dir . $filename);
    imagedestroy($image);
    
    echo "✅ Created: " . $filename . "<br>";
}

echo "<hr>";
echo "✅ All placeholder images created!<br>";
echo "📁 Location: " . realpath($img_dir) . "<br>";

// Now update database
require_once 'includes/config.php';

$updated = 0;
for ($i = 1; $i <= 10; $i++) {
    $image_url = 'images/products/placeholder' . $i . '.png';
    $sql = "UPDATE products SET image_url = '$image_url' WHERE id = $i";
    if ($conn->query($sql)) {
        $updated++;
        echo "✅ Updated product #" . $i . "<br>";
    }
}

echo "<hr>";
echo "✅ Database updated: $updated products<br>";
echo "<a href='products.php'>← Go to Products Page</a>";
?>
