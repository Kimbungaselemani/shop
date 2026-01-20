<?php
require_once 'includes/config.php';

// This page updates sample products with placeholder images
// It creates a beautiful placeholder for each product

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add_images') {
        // Create images/products directory if not exists
        $img_dir = 'images/products/';
        if (!is_dir($img_dir)) {
            mkdir($img_dir, 0755, true);
        }

        // Get all products without images
        $result = $conn->query("SELECT id, name FROM products WHERE image_url IS NULL OR image_url = ''");
        
        $updated = 0;
        while ($product = $result->fetch_assoc()) {
            // Create a beautiful placeholder image using PHP GD
            $width = 600;
            $height = 600;
            $image = imagecreatetruecolor($width, $height);
            
            // Nice gradient colors based on product name
            $colors = [
                ['from' => [52, 152, 219], 'to' => [41, 128, 185]], // Blue
                ['from' => [46, 204, 113], 'to' => [39, 174, 96]],  // Green
                ['from' => [155, 89, 182], 'to' => [142, 68, 173]], // Purple
                ['from' => [230, 126, 34], 'to' => [211, 84, 0]],   // Orange
                ['from' => [231, 76, 60], 'to' => [192, 57, 43]],   // Red
                ['from' => [52, 73, 94], 'to' => [44, 62, 80]],     // Gray
                ['from' => [26, 188, 156], 'to' => [22, 160, 133]], // Teal
                ['from' => [241, 196, 15], 'to' => [183, 149, 11]], // Yellow
                ['from' => [149, 165, 166], 'to' => [127, 140, 141]], // Light Gray
                ['from' => [108, 52, 131], 'to' => [88, 42, 107]], // Dark Purple
            ];
            
            // Select color based on product ID
            $color_index = $product['id'] % count($colors);
            $color = $colors[$color_index];
            
            // Create gradient
            for ($y = 0; $y < $height; $y++) {
                $ratio = $y / $height;
                $r = (int)($color['from'][0] + ($color['to'][0] - $color['from'][0]) * $ratio);
                $g = (int)($color['from'][1] + ($color['to'][1] - $color['from'][1]) * $ratio);
                $b = (int)($color['from'][2] + ($color['to'][2] - $color['from'][2]) * $ratio);
                
                $line_color = imagecolorallocate($image, $r, $g, $b);
                imageline($image, 0, $y, $width, $y, $line_color);
            }
            
            // Add text
            $text_color = imagecolorallocate($image, 255, 255, 255);
            $font = 5;
            
            // Product name
            $text = substr($product['name'], 0, 30);
            $text_width = strlen($text) * imagefontwidth($font);
            $text_height = imagefontheight($font);
            $x = ($width - $text_width) / 2;
            $y = ($height - $text_height) / 2;
            
            imagestring($image, $font, $x, $y - 30, $text, $text_color);
            imagestring($image, $font, $x, $y + 30, '📦', $text_color);
            
            // Save image
            $filename = 'product_' . $product['id'] . '.png';
            $filepath = $img_dir . $filename;
            
            if (imagepng($image, $filepath)) {
                // Update database
                $image_url = 'images/products/' . $filename;
                $product_id = intval($product['id']);
                $update_sql = "UPDATE products SET image_url = '$image_url' WHERE id = $product_id";
                if ($conn->query($update_sql)) {
                    $updated++;
                }
            }
            
            imagedestroy($image);
        }
        
        $success = "✅ Updated $updated products with placeholder images!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Product Images</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>css/style.css">
    <style>
        .setup-container {
            max-width: 600px;
            margin: 60px auto;
            padding: 30px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        h1 {
            color: var(--primary-color);
            margin-bottom: 20px;
        }
        .info-box {
            background: #e7f3ff;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid var(--primary-color);
        }
        .btn-setup {
            background: var(--primary-color);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin: 20px 10px;
        }
        .btn-setup:hover {
            background: var(--secondary-color);
        }
        .success-box {
            background: #d4edda;
            padding: 15px;
            border-radius: 5px;
            color: #155724;
            margin: 20px 0;
            border-left: 4px solid #28a745;
        }
        .steps {
            text-align: left;
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .steps li {
            margin: 10px 0;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <header>
        <div class="navbar">
            <a href="<?php echo SITE_URL; ?>" class="logo">🛒 <?php echo SITE_NAME; ?></a>
            <div style="margin-left: auto;">
                <a href="<?php echo SITE_URL; ?>products.php" class="btn btn-small">← Back to Shop</a>
            </div>
        </div>
    </header>

    <div class="setup-container">
        <h1>🖼️ Setup Product Images</h1>
        
        <div class="info-box">
            <p>Sample products don't have images yet. Click the button below to automatically generate beautiful placeholder images for all products!</p>
        </div>

        <?php if (!empty($success)): ?>
            <div class="success-box"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div style="background: #f8d7da; padding: 15px; border-radius: 5px; color: #721c24; border-left: 4px solid #dc3545;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="action" value="add_images">
            <button type="submit" class="btn-setup">✨ Generate Images for All Products</button>
        </form>

        <div class="steps">
            <h3>What happens:</h3>
            <ol>
                <li>✅ Creates beautiful placeholder images for each product</li>
                <li>✅ Each product gets a unique color gradient</li>
                <li>✅ Images saved in: <code>images/products/</code></li>
                <li>✅ Database updated with image URLs</li>
                <li>✅ Customer shop will show images immediately</li>
            </ol>
        </div>

        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd;">
            <p style="font-size: 14px; color: #666;">After clicking the button:</p>
            <ol style="text-align: left;">
                <li>Go to: <a href="<?php echo SITE_URL; ?>products.php" style="color: var(--primary-color);">Products Page</a></li>
                <li>Refresh page (Ctrl+F5)</li>
                <li>You'll see all products with images! 📸</li>
            </ol>
        </div>

        <hr style="margin: 30px 0;">

        <h3>Or Add Your Own Images:</h3>
        <ol style="text-align: left;">
            <li>Click <strong>⚙️ Admin</strong> button (top left)</li>
            <li>Go to <strong>📦 Products</strong></li>
            <li>Click <strong>Edit</strong> on a product</li>
            <li>Select your own image</li>
            <li>Click <strong>Update Product</strong></li>
        </ol>
    </div>

    <script src="<?php echo SITE_URL; ?>js/main.js"></script>
</body>
</html>
