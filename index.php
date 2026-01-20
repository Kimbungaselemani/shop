<?php
require_once 'includes/config.php';

$page_title = 'Home';

// Get featured products
$featured_sql = "SELECT id, name, description, price, image_url FROM products WHERE featured = 1 AND is_active = 1 LIMIT 6";
$featured_result = $conn->query($featured_sql);
?>

<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Welcome to <?php echo SITE_NAME; ?></h1>
        <p>Your Premier Online Shopping Destination in Tanzania</p>
        <p style="font-size: 16px; margin: 20px 0;">Premium Electronics & Accessories at Unbeatable Prices</p>
        <?php if (!is_user_logged_in()): ?>
            <a href="<?php echo SITE_URL; ?>register.php" class="btn">Get Started</a>
        <?php else: ?>
            <a href="<?php echo SITE_URL; ?>products.php" class="btn">Shop Now</a>
        <?php endif; ?>
    </div>
</section>

<!-- Featured Products -->
<section class="products-section">
    <div class="container">
        <h2 class="section-title">Featured Products</h2>
        
        <?php if ($featured_result && $featured_result->num_rows > 0): ?>
            <div class="products-grid">
                <?php while ($product = $featured_result->fetch_assoc()): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <?php if (!empty($product['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php else: ?>
                                <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #e0e0e0 0%, #f0f0f0 100%); display: flex; align-items: center; justify-content: center; color: #999;">
                                    No Image
                                </div>
                            <?php endif; ?>
                            <span class="product-badge">Featured</span>
                        </div>
                        <div class="product-info">
                            <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 100)); ?>...</p>
                            <div class="product-price"><?php echo CURRENCY_SYMBOL; ?> <?php echo format_price($product['price']); ?></div>
                            <div class="product-actions">
                                <button class="add-to-cart" onclick="addToCart(<?php echo $product['id']; ?>)">Add to Cart</button>
                                <a href="product.php?id=<?php echo $product['id']; ?>" style="background: #666; color: white; display: flex; align-items: center; justify-content: center; text-decoration: none; border-radius: 5px;">Details</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p class="no-products">No featured products available yet.</p>
        <?php endif; ?>

        <div style="text-align: center; margin-top: 40px;">
            <a href="<?php echo SITE_URL; ?>products.php" class="btn btn-primary">View All Products</a>
        </div>
    </div>
</section>

<!-- Benefits Section -->
<section style="background: #f9f9f9; padding: 50px 20px; margin: 50px 0;">
    <div class="container">
        <h2 class="section-title">Why Choose Us</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
            <div style="text-align: center;">
                <div style="font-size: 48px; margin-bottom: 15px;">✓</div>
                <h3 style="color: var(--primary-color); margin-bottom: 10px;">Quality Assured</h3>
                <p>All products are carefully selected and verified for quality</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 48px; margin-bottom: 15px;">🚚</div>
                <h3 style="color: var(--primary-color); margin-bottom: 10px;">Fast Delivery</h3>
                <p>Quick and reliable delivery across Tanzania</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 48px; margin-bottom: 15px;">🔒</div>
                <h3 style="color: var(--primary-color); margin-bottom: 10px;">Secure Shopping</h3>
                <p>SSL encrypted transactions and secure payment gateway</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 48px; margin-bottom: 15px;">💬</div>
                <h3 style="color: var(--primary-color); margin-bottom: 10px;">24/7 Support</h3>
                <p>Dedicated customer support team available to help</p>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section style="background: var(--primary-color); color: white; padding: 50px 20px; margin: 50px 0;">
    <div class="container">
        <h2 style="text-align: center; margin-bottom: 30px; font-size: 32px;">Subscribe to Our Newsletter</h2>
        <form style="max-width: 500px; margin: 0 auto; display: flex; gap: 10px;">
            <input type="email" placeholder="Enter your email" required style="flex: 1; padding: 12px; border: none; border-radius: 5px;">
            <button type="submit" class="btn" style="background: var(--accent-color); color: var(--primary-color);">Subscribe</button>
        </form>
        <p style="text-align: center; margin-top: 15px; font-size: 14px;">Get exclusive offers and updates delivered to your inbox</p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
    // Update cart count on page load
    document.addEventListener('DOMContentLoaded', function() {
        updateCartCount();
    });
</script>
