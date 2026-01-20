<?php
require_once 'includes/config.php';

$page_title = 'Order Confirmation';

if (!is_user_logged_in()) {
    redirect(SITE_URL . 'login.php');
}

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if ($order_id <= 0) {
    redirect(SITE_URL . 'index.php');
}

// Get order details
$order = $conn->query("SELECT * FROM orders WHERE id = $order_id AND user_id = {$_SESSION['user_id']}")->fetch_assoc();

if (!$order) {
    redirect(SITE_URL . 'index.php');
}

// Get order items
$items_result = $conn->query("SELECT * FROM order_items WHERE order_id = $order_id");
$items = [];
while ($item = $items_result->fetch_assoc()) {
    $items[] = $item;
}
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <div style="max-width: 800px; margin: 50px auto;">
        <!-- Success Message -->
        <div class="alert alert-success" style="text-align: center; padding: 30px;">
            <h2 style="color: var(--success-color); margin-bottom: 10px;">✓ Order Confirmed!</h2>
            <p>Thank you for your order. Your order has been successfully received.</p>
        </div>

        <!-- Order Details -->
        <div style="background: white; padding: 30px; border-radius: 8px; margin: 30px 0; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <h3 style="color: var(--primary-color); margin-bottom: 20px;">Order Summary</h3>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                <div>
                    <p><strong>Order Number:</strong><br><?php echo htmlspecialchars($order['order_number']); ?></p>
                    <p style="margin-top: 10px;"><strong>Order Date:</strong><br><?php echo date('F d, Y H:i', strtotime($order['order_date'])); ?></p>
                    <p style="margin-top: 10px;"><strong>Order Status:</strong><br>
                        <span style="background: var(--info-color); color: white; padding: 5px 10px; border-radius: 3px;">
                            <?php echo ucfirst(str_replace('_', ' ', $order['order_status'])); ?>
                        </span>
                    </p>
                </div>

                <div>
                    <p><strong>Payment Status:</strong><br>
                        <span style="background: <?php echo $order['payment_status'] === 'completed' ? 'var(--success-color)' : 'var(--warning-color)'; ?>; color: white; padding: 5px 10px; border-radius: 3px;">
                            <?php echo ucfirst($order['payment_status']); ?>
                        </span>
                    </p>
                    <p style="margin-top: 10px;"><strong>Payment Method:</strong><br><?php echo ucwords(str_replace('_', ' ', $order['payment_method'])); ?></p>
                    <?php if (!empty($order['transaction_id'])): ?>
                        <p style="margin-top: 10px;"><strong>Transaction ID:</strong><br><?php echo htmlspecialchars($order['transaction_id']); ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Order Items -->
            <h3 style="color: var(--primary-color); margin: 30px 0 20px;">Items Ordered</h3>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><?php echo CURRENCY_SYMBOL; ?> <?php echo format_price($item['unit_price']); ?></td>
                            <td><?php echo CURRENCY_SYMBOL; ?> <?php echo format_price($item['subtotal']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Totals -->
            <div style="text-align: right; margin-top: 20px;">
                <p style="margin-bottom: 10px;"><strong>Subtotal:</strong> <?php echo CURRENCY_SYMBOL; ?> <?php echo format_price($order['total_amount'] - $order['tax_amount']); ?></p>
                <p style="margin-bottom: 10px;"><strong>Tax (<?php echo (TAX_RATE * 100); ?>%):</strong> <?php echo CURRENCY_SYMBOL; ?> <?php echo format_price($order['tax_amount']); ?></p>
                <p style="margin-bottom: 10px;"><strong>Shipping:</strong> <?php echo CURRENCY_SYMBOL; ?> <?php echo format_price($order['shipping_amount']); ?></p>
                <p style="font-size: 18px; color: var(--secondary-color); margin-top: 15px; padding-top: 15px; border-top: 2px solid var(--border-color);">
                    <strong>Total: <?php echo CURRENCY_SYMBOL; ?> <?php echo format_price($order['total_amount']); ?></strong>
                </p>
            </div>

            <!-- Delivery Address -->
            <h3 style="color: var(--primary-color); margin: 30px 0 20px;">Delivery Address</h3>
            <p><?php echo htmlspecialchars($order['delivery_address']); ?></p>
            <p><?php echo htmlspecialchars($order['delivery_city']); ?>, <?php echo htmlspecialchars($order['delivery_country']); ?></p>
        </div>

        <!-- Next Steps -->
        <div style="background: #f0f8ff; padding: 20px; border-radius: 8px; border-left: 4px solid var(--info-color); margin-bottom: 30px;">
            <h3 style="color: var(--primary-color); margin-bottom: 15px;">📧 What's Next?</h3>
            <p>A confirmation email has been sent to <strong><?php echo htmlspecialchars($order['delivery_city']); ?></strong></p>
            <p style="margin-top: 10px;">You can track your order progress in your <a href="<?php echo SITE_URL; ?>orders.php" style="color: var(--secondary-color); font-weight: bold;">My Orders</a> section.</p>
            <p style="margin-top: 10px;">We'll notify you when your order is being prepared and shipped.</p>
        </div>

        <!-- Action Buttons -->
        <div style="text-align: center;">
            <a href="<?php echo SITE_URL; ?>orders.php" class="btn btn-primary" style="margin-right: 10px;">View My Orders</a>
            <a href="<?php echo SITE_URL; ?>products.php" class="btn btn-secondary" style="background: #666; color: white;">Continue Shopping</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
