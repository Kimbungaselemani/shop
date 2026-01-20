<?php
require_once 'includes/config.php';

$page_title = 'Products';

// Pagination
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$per_page = 12;
$offset = ($page - 1) * $per_page;

// Get total products
$count_result = $conn->query("SELECT COUNT(*) as total FROM products WHERE is_active = 1");
$count_row = $count_result->fetch_assoc();
$total_products = $count_row['total'];
$total_pages = ceil($total_products / $per_page);

// Get products
$sql = "SELECT id, name, description, price, image_url, stock FROM products WHERE is_active = 1 ORDER BY date_created DESC LIMIT $offset, $per_page";
$result = $conn->query($sql);
?>

<?php include 'includes/header.php'; ?>

<div class="container" style="margin: 50px 0;">
    <h1 style="color: var(--primary-color); margin-bottom: 30px;">Our Products</h1>

    <?php if ($result && $result->num_rows > 0): ?>
        <div class="products-grid">
            <?php while ($product = $result->fetch_assoc()): ?>
                <div class="product-card">
                    <div class="product-image">
                        <?php if (!empty($product['image_url'])): ?>
                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <?php else: ?>
                            <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #e0e0e0 0%, #f0f0f0 100%); display: flex; align-items: center; justify-content: center; color: #999;">
                                No Image
                            </div>
                        <?php endif; ?>
                        <?php if ($product['stock'] > 0): ?>
                            <span class="product-badge">In Stock</span>
                        <?php else: ?>
                            <span class="product-badge" style="background: #dc3545;">Out of Stock</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 100)); ?>...</p>
                        <div class="product-price"><?php echo CURRENCY_SYMBOL; ?> <?php echo format_price($product['price']); ?></div>
                        <div class="product-actions">
                            <button class="add-to-cart" onclick="addToCart(<?php echo $product['id']; ?>)" <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>Add to Cart</button>
                            <a href="product.php?id=<?php echo $product['id']; ?>" style="background: #666; color: white; display: flex; align-items: center; justify-content: center; text-decoration: none; border-radius: 5px;">Details</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <div style="text-align: center; margin: 40px 0;">
                <?php if ($page > 1): ?>
                    <a href="products.php?page=<?php echo $page - 1; ?>" class="btn btn-primary" style="margin: 0 5px;">← Previous</a>
                <?php endif; ?>

                <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                    <?php if ($i === $page): ?>
                        <button class="btn btn-primary" style="margin: 0 5px; background: var(--secondary-color);"><?php echo $i; ?></button>
                    <?php else: ?>
                        <a href="products.php?page=<?php echo $i; ?>" class="btn btn-primary" style="margin: 0 5px;"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                    <a href="products.php?page=<?php echo $page + 1; ?>" class="btn btn-primary" style="margin: 0 5px;">Next →</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <p class="no-products">No products available at this time.</p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
