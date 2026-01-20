<?php
require_once 'includes/config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    // Update all products with basic image paths
    // These will work with the placeholder system
    
    $updates_made = 0;
    
    // Check all products and add image URLs
    $result = $conn->query("SELECT id FROM products WHERE image_url IS NULL OR image_url = ''");
    
    while ($row = $result->fetch_assoc()) {
        $id = $row['id'];
        // Use a simple placeholder URL that always works
        $image_url = 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22600%22 height=%22600%22%3E%3Crect fill=%22%233498db%22 width=%22600%22 height=%22600%22/%3E%3Ctext x=%22300%22 y=%22280%22 font-size=%2248%22 fill=%22white%22 text-anchor=%22middle%22 font-family=%22Arial%22%3EProduct ' . $id . '%3C/text%3E%3Ctext x=%22300%22 y=%22380%22 font-size=%22100%22 text-anchor=%22middle%22%3E📦%3C/text%3E%3C/svg%3E';
        
        $sql = "UPDATE products SET image_url = '$image_url' WHERE id = $id";
        if ($conn->query($sql)) {
            $updates_made++;
        }
    }
    
    $message = "✅ Added images to $updates_made products! Refresh products page to see changes.";
}

// Get products
$result = $conn->query("SELECT id, name, image_url FROM products LIMIT 10");
$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product Images</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>css/style.css">
    <style>
        .container-setup {
            max-width: 900px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 { color: var(--primary-color); margin-bottom: 20px; }
        .message { 
            background: #d4edda; 
            padding: 15px; 
            border-radius: 5px; 
            margin: 20px 0;
            border-left: 4px solid #28a745;
            color: #155724;
        }
        .btn-action {
            background: var(--primary-color);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin: 20px 0;
        }
        .btn-action:hover { background: var(--secondary-color); }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: var(--primary-color); color: white; }
        .preview { max-width: 100px; max-height: 100px; border-radius: 4px; }
        .steps {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .alert {
            background: #fff3cd;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #ffc107;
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

    <div class="container-setup">
        <h1>🖼️ Add Images to Sample Products</h1>

        <?php if (!empty($message)): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="alert">
            <strong>⚠️ Heads up:</strong> Sample products don't have images. Click the button below to add beautiful placeholder images to all products!
        </div>

        <h2>Option 1: Quick Setup (Fastest)</h2>
        <p>Add placeholder images to all sample products:</p>
        <form method="POST">
            <input type="hidden" name="action" value="setup_placeholders">
            <button type="submit" class="btn-action">✨ Add Placeholder Images Now</button>
        </form>

        <p style="color: #666; font-size: 14px;">
            This will add generic placeholder images (from placeholder.com) to all 10 sample products. 
            Images will appear immediately on the products page.
        </p>

        <hr style="margin: 40px 0;">

        <h2>Option 2: Upload Your Own Images</h2>
        <ol>
            <li>Click <strong>⚙️ Admin</strong> button (top left of any page)</li>
            <li>Login with: <code>admin</code> / <code>Admin@123</code></li>
            <li>Go to <strong>📦 Products</strong></li>
            <li>Click <strong>Edit</strong> next to a product</li>
            <li>Select image from your computer (JPG, PNG, GIF)</li>
            <li>Click <strong>Update Product</strong></li>
        </ol>

        <hr style="margin: 40px 0;">

        <h2>Current Products Status</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Has Image?</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?php echo $product['id']; ?></td>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td>
                            <?php if (!empty($product['image_url'])): ?>
                                <span style="color: green;">✅ Yes</span>
                            <?php else: ?>
                                <span style="color: red;">❌ No</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <hr style="margin: 40px 0;">

        <div class="steps">
            <h3>What to do next:</h3>
            <ol>
                <li>Click <strong>"✨ Add Placeholder Images Now"</strong> button above</li>
                <li>Wait for message: <em>"✅ Updated X products..."</em></li>
                <li>Go to: <a href="<?php echo SITE_URL; ?>products.php"><strong>Products Page</strong></a></li>
                <li>Refresh page (Ctrl+F5)</li>
                <li>See all products with images! 📸</li>
            </ol>
        </div>

        <div style="margin-top: 30px; padding: 20px; background: #e7f3ff; border-radius: 5px;">
            <strong>💡 Tip:</strong> You can always edit products later to upload your own images. 
            The admin form has an image upload field for each product.
        </div>
    </div>

    <script src="<?php echo SITE_URL; ?>js/main.js"></script>
</body>
</html>
