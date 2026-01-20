<?php
require_once 'includes/config.php';

$page_title = 'Shopping Cart';

// Check if user is logged in
if (!is_user_logged_in()) {
    redirect(SITE_URL . 'login.php');
}

$user_id = $_SESSION['user_id'];

// Get cart items
$sql = "SELECT c.id, c.quantity, p.id as product_id, p.name, p.price, p.image_url 
        FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = $user_id 
        ORDER BY c.added_date DESC";

$result = $conn->query($sql);
$cart_items = [];
$subtotal = 0;

while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $subtotal += $row['price'] * $row['quantity'];
}

$tax_amount = $subtotal * TAX_RATE;
$total = $subtotal + $tax_amount;
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <h1 style="color: var(--primary-color); margin: 40px 0 30px;">Shopping Cart</h1>

    <?php if (!empty($cart_items)): ?>
        <div class="cart-container">
            <div class="cart-items">
                <h3 style="margin-bottom: 20px; color: var(--primary-color);">Items in Your Cart (<?php echo count($cart_items); ?>)</h3>

                <?php foreach ($cart_items as $item): ?>
                    <div class="cart-item">
                        <div class="cart-item-image">
                            <?php if (!empty($item['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <?php endif; ?>
                        </div>
                        <div class="cart-item-details">
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p><?php echo CURRENCY_SYMBOL; ?> <?php echo format_price($item['price']); ?> each</p>
                        </div>
                        <div class="quantity-control">
                            <button onclick="updateQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] - 1; ?>)">−</button>
                            <input type="number" value="<?php echo $item['quantity']; ?>" min="1" onchange="updateQuantity(<?php echo $item['id']; ?>, this.value)">
                            <button onclick="updateQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] + 1; ?>)">+</button>
                        </div>
                        <div class="cart-item-price">
                            <?php echo CURRENCY_SYMBOL; ?> <?php echo format_price($item['price'] * $item['quantity']); ?>
                        </div>
                        <button class="remove-btn" onclick="removeFromCart(<?php echo $item['id']; ?>)">Remove</button>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="cart-summary">
                <h3 style="color: var(--primary-color); margin-bottom: 20px;">Order Summary</h3>
                
                <div class="summary-item">
                    <span class="summary-label">Subtotal:</span>
                    <span><?php echo CURRENCY_SYMBOL; ?> <?php echo format_price($subtotal); ?></span>
                </div>

                <div class="summary-item">
                    <span class="summary-label">Tax (<?php echo (TAX_RATE * 100); ?>%):</span>
                    <span><?php echo CURRENCY_SYMBOL; ?> <?php echo format_price($tax_amount); ?></span>
                </div>

                <div class="summary-item">
                    <span class="summary-label">Shipping:</span>
                    <span><?php echo CURRENCY_SYMBOL; ?> 0.00</span>
                </div>

                <div class="summary-item">
                    <span class="summary-total">Total:</span>
                    <span class="summary-total"><?php echo CURRENCY_SYMBOL; ?> <?php echo format_price($total); ?></span>
                </div>

                <form action="checkout.php" method="POST" style="margin-top: 30px;">
                    <button type="submit" class="btn btn-success" style="width: 100%; font-size: 16px; padding: 15px;">
                        Proceed to Checkout
                    </button>
                </form>

                <a href="<?php echo SITE_URL; ?>products.php" class="btn btn-primary" style="width: 100%; text-align: center; margin-top: 10px; display: block;">
                    Continue Shopping
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-info" style="margin: 30px 0;">
            Your cart is empty.
        </div>
        <div style="text-align: center;">
            <a href="<?php echo SITE_URL; ?>products.php" class="btn btn-primary">Start Shopping</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
