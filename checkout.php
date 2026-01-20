<?php
require_once 'includes/config.php';

$page_title = 'Checkout';

if (!is_user_logged_in()) {
    redirect(SITE_URL . 'login.php');
}

$user_id = $_SESSION['user_id'];

// Get user information
$user = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();

// Get cart items and calculate totals
$cart_result = $conn->query("SELECT c.id, c.quantity, p.id as product_id, p.name, p.price 
                             FROM cart c 
                             JOIN products p ON c.product_id = p.id 
                             WHERE c.user_id = $user_id");

$cart_items = [];
$subtotal = 0;

while ($row = $cart_result->fetch_assoc()) {
    $cart_items[] = $row;
    $subtotal += $row['price'] * $row['quantity'];
}

if (empty($cart_items)) {
    redirect(SITE_URL . 'cart.php');
}

$tax_amount = $subtotal * TAX_RATE;
$shipping_amount = 0;
$total = $subtotal + $tax_amount + $shipping_amount;

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!verify_token($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request';
    } else {
        $first_name = trim(escape_string($_POST['first_name'] ?? ''));
        $last_name = trim(escape_string($_POST['last_name'] ?? ''));
        $email = trim(escape_string($_POST['email'] ?? ''));
        $phone = trim(escape_string($_POST['phone'] ?? ''));
        $address = trim(escape_string($_POST['address'] ?? ''));
        $city = trim(escape_string($_POST['city'] ?? ''));
        $country = trim(escape_string($_POST['country'] ?? ''));
        $payment_method = trim(escape_string($_POST['payment_method'] ?? ''));

        // Validation
        if (empty($first_name)) $error = 'First name is required';
        elseif (empty($last_name)) $error = 'Last name is required';
        elseif (empty($address)) $error = 'Address is required';
        elseif (empty($city)) $error = 'City is required';
        elseif (empty($payment_method)) $error = 'Payment method is required';
        else {
            // Create order
            $order_number = 'ORD-' . date('YmdHis') . '-' . $user_id;
            $order_status = 'pending';
            $payment_status = 'pending';

            $order_sql = "INSERT INTO orders (
                order_number, user_id, total_amount, tax_amount, shipping_amount,
                order_status, payment_status, payment_method, delivery_address,
                delivery_city, delivery_country
            ) VALUES (
                '$order_number', $user_id, $total, $tax_amount, $shipping_amount,
                '$order_status', '$payment_status', '$payment_method', '$address',
                '$city', '$country'
            )";

            if ($conn->query($order_sql)) {
                $order_id = $conn->insert_id;

                // Add order items
                foreach ($cart_items as $item) {
                    $item_sql = "INSERT INTO order_items (
                        order_id, product_id, product_name, quantity, unit_price, subtotal
                    ) VALUES (
                        $order_id, {$item['product_id']}, '{$item['name']}', {$item['quantity']}, {$item['price']}, " . ($item['price'] * $item['quantity']) . "
                    )";
                    $conn->query($item_sql);

                    // Update product stock
                    $conn->query("UPDATE products SET stock = stock - {$item['quantity']} WHERE id = {$item['product_id']}");
                }

                // Clear cart
                $conn->query("DELETE FROM cart WHERE user_id = $user_id");

                // Store order ID in session for payment
                $_SESSION['order_id'] = $order_id;
                $_SESSION['order_total'] = $total;
                $_SESSION['payment_method'] = $payment_method;

                // Redirect to payment page
                redirect(SITE_URL . 'payment.php?order_id=' . $order_id);
            } else {
                $error = 'Failed to create order: ' . $conn->error;
            }
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="checkout-container">
        <h1 style="color: var(--primary-color); margin-bottom: 30px;">Checkout</h1>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

            <!-- Billing Address -->
            <h3 style="color: var(--primary-color); margin: 30px 0 20px;">Billing Address</h3>

            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">First Name *</label>
                    <input type="text" id="first_name" name="first_name" required value="<?php echo htmlspecialchars($user['first_name']); ?>">
                </div>
                <div class="form-group">
                    <label for="last_name">Last Name *</label>
                    <input type="text" id="last_name" name="last_name" required value="<?php echo htmlspecialchars($user['last_name']); ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($user['email']); ?>">
            </div>

            <div class="form-group">
                <label for="phone">Phone Number *</label>
                <input type="tel" id="phone" name="phone" required value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="address">Street Address *</label>
                <input type="text" id="address" name="address" required value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="city">City *</label>
                    <input type="text" id="city" name="city" required value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="country">Country *</label>
                    <select id="country" name="country" required>
                        <option value="">Select Country</option>
                        <option value="Tanzania" <?php echo ($user['country'] ?? '') === 'Tanzania' ? 'selected' : ''; ?>>Tanzania</option>
                        <option value="Kenya">Kenya</option>
                        <option value="Uganda">Uganda</option>
                        <option value="Rwanda">Rwanda</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>

            <!-- Order Summary -->
            <h3 style="color: var(--primary-color); margin: 30px 0 20px;">Order Summary</h3>
            
            <table class="data-table" style="margin-bottom: 20px;">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo CURRENCY_SYMBOL; ?> <?php echo format_price($item['price']); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><?php echo CURRENCY_SYMBOL; ?> <?php echo format_price($item['price'] * $item['quantity']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div style="text-align: right; margin-bottom: 30px;">
                <p><strong>Subtotal:</strong> <?php echo CURRENCY_SYMBOL; ?> <?php echo format_price($subtotal); ?></p>
                <p><strong>Tax (<?php echo (TAX_RATE * 100); ?>%):</strong> <?php echo CURRENCY_SYMBOL; ?> <?php echo format_price($tax_amount); ?></p>
                <p style="font-size: 18px; color: var(--secondary-color); margin-top: 10px;">
                    <strong>Total: <?php echo CURRENCY_SYMBOL; ?> <?php echo format_price($total); ?></strong>
                </p>
            </div>

            <!-- Payment Method -->
            <h3 style="color: var(--primary-color); margin: 30px 0 20px;">Payment Method</h3>

            <div class="payment-methods">
                <div class="payment-option" data-payment="stripe" onclick="selectPaymentMethod('stripe')">
                    <input type="radio" name="payment_method" value="stripe" required>
                    <strong>💳 Credit/Debit Card (Stripe)</strong>
                    <p style="margin: 5px 0 0 25px; font-size: 14px; color: #666;">Secure payment via Stripe (Test Mode)</p>
                </div>

                <div class="payment-option" data-payment="mobile_money" onclick="selectPaymentMethod('mobile_money')">
                    <input type="radio" name="payment_method" value="mobile_money">
                    <strong>📱 Mobile Money</strong>
                    <p style="margin: 5px 0 0 25px; font-size: 14px; color: #666;">Pay via M-Pesa, Vodacom, Tigo (Demo)</p>
                </div>

                <div class="payment-option" data-payment="bank_transfer" onclick="selectPaymentMethod('bank_transfer')">
                    <input type="radio" name="payment_method" value="bank_transfer">
                    <strong>🏦 Bank Transfer</strong>
                    <p style="margin: 5px 0 0 25px; font-size: 14px; color: #666;">Direct bank transfer (Demo)</p>
                </div>

                <div class="payment-option" data-payment="cash_on_delivery" onclick="selectPaymentMethod('cash_on_delivery')">
                    <input type="radio" name="payment_method" value="cash_on_delivery">
                    <strong>💵 Cash on Delivery</strong>
                    <p style="margin: 5px 0 0 25px; font-size: 14px; color: #666;">Pay when your order arrives</p>
                </div>
            </div>

            <!-- Terms & Conditions -->
            <div class="form-group" style="margin: 30px 0;">
                <input type="checkbox" id="terms" required>
                <label for="terms" style="display: inline; margin-left: 10px;">
                    I agree to the <a href="terms.php" target="_blank">Terms of Service</a> and <a href="privacy.php" target="_blank">Privacy Policy</a>
                </label>
            </div>

            <button type="submit" class="btn btn-success" style="width: 100%; font-size: 16px; padding: 15px; margin-bottom: 10px;">
                Complete Order
            </button>

            <a href="<?php echo SITE_URL; ?>cart.php" class="btn btn-primary" style="width: 100%; text-align: center; display: block;">
                Back to Cart
            </a>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
