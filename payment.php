<?php
require_once 'includes/config.php';

$page_title = 'Payment';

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

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = $order['payment_method'];
    $transaction_id = 'TXN-' . uniqid();

    // Simulate payment processing based on method
    switch ($payment_method) {
        case 'stripe':
            // Simulate Stripe payment
            $card_number = isset($_POST['card_number']) ? escape_string($_POST['card_number']) : '';
            $card_expiry = isset($_POST['card_expiry']) ? escape_string($_POST['card_expiry']) : '';
            $card_cvc = isset($_POST['card_cvc']) ? escape_string($_POST['card_cvc']) : '';

            // Validate card details
            if (empty($card_number) || strlen(preg_replace('/\D/', '', $card_number)) < 13) {
                $error = 'Invalid card number';
            } elseif (empty($card_expiry)) {
                $error = 'Invalid expiry date';
            } elseif (empty($card_cvc) || strlen($card_cvc) < 3) {
                $error = 'Invalid CVC';
            } else {
                // Simulate successful payment (demo mode)
                $payment_status = 'completed';
                $order_status = 'confirmed';
            }
            break;

        case 'mobile_money':
            // Simulate Mobile Money payment
            $phone_number = isset($_POST['phone_number']) ? escape_string($_POST['phone_number']) : '';
            
            if (empty($phone_number)) {
                $error = 'Phone number is required';
            } else {
                // Simulate successful payment
                $payment_status = 'completed';
                $order_status = 'confirmed';
            }
            break;

        case 'bank_transfer':
            // Bank transfer - mark as pending for manual verification
            $payment_status = 'pending';
            $order_status = 'pending_payment';
            break;

        case 'cash_on_delivery':
            // Cash on delivery
            $payment_status = 'pending';
            $order_status = 'confirmed';
            break;

        default:
            $error = 'Invalid payment method';
    }

    if (empty($error)) {
        // Record payment
        $payment_sql = "INSERT INTO payments (order_id, user_id, payment_method, amount, transaction_id, payment_status) 
                       VALUES ($order_id, {$_SESSION['user_id']}, '$payment_method', {$order['total_amount']}, '$transaction_id', '$payment_status')";
        
        if ($conn->query($payment_sql)) {
            // Update order status
            $update_sql = "UPDATE orders SET payment_status = '$payment_status', order_status = '$order_status', transaction_id = '$transaction_id' WHERE id = $order_id";
            $conn->query($update_sql);

            // Redirect to success page
            redirect(SITE_URL . 'order_confirmation.php?order_id=' . $order_id);
        } else {
            $error = 'Payment processing failed: ' . $conn->error;
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="checkout-container" style="max-width: 600px;">
        <h1 style="color: var(--primary-color); margin-bottom: 30px;">Payment</h1>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Order Summary -->
        <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
            <h3 style="color: var(--primary-color); margin-bottom: 15px;">Order Details</h3>
            <p><strong>Order Number:</strong> <?php echo htmlspecialchars($order['order_number']); ?></p>
            <p><strong>Amount:</strong> <?php echo CURRENCY_SYMBOL; ?> <?php echo format_price($order['total_amount']); ?></p>
            <p><strong>Payment Method:</strong> <?php echo ucwords(str_replace('_', ' ', $order['payment_method'])); ?></p>
        </div>

        <!-- Payment Form -->
        <form method="POST" action="">
            <?php if ($order['payment_method'] === 'stripe'): ?>
                <h3 style="color: var(--primary-color); margin-bottom: 20px;">Card Details</h3>

                <div class="form-group">
                    <label for="cardholder">Cardholder Name *</label>
                    <input type="text" id="cardholder" name="cardholder" required>
                </div>

                <div class="form-group">
                    <label for="card_number">Card Number *</label>
                    <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label for="card_expiry">Expiry Date *</label>
                        <input type="text" id="card_expiry" name="card_expiry" placeholder="MM/YY" maxlength="5" required>
                    </div>
                    <div class="form-group">
                        <label for="card_cvc">CVC *</label>
                        <input type="text" id="card_cvc" name="card_cvc" placeholder="123" maxlength="4" required>
                    </div>
                </div>

                <div class="alert alert-info">
                    <strong>Demo Mode:</strong> Use test card 4242 4242 4242 4242, any future expiry, any CVC
                </div>

            <?php elseif ($order['payment_method'] === 'mobile_money'): ?>
                <h3 style="color: var(--primary-color); margin-bottom: 20px;">Mobile Money Details</h3>

                <div class="form-group">
                    <label for="phone_number">Phone Number (M-Pesa/Vodacom/Tigo) *</label>
                    <input type="tel" id="phone_number" name="phone_number" placeholder="+255700000000" required>
                </div>

                <div class="alert alert-info">
                    <strong>Demo Mode:</strong> Enter any valid phone number. In production, you'll be prompted on your phone.
                </div>

            <?php elseif ($order['payment_method'] === 'bank_transfer'): ?>
                <h3 style="color: var(--primary-color); margin-bottom: 20px;">Bank Transfer Details</h3>

                <div class="alert alert-warning">
                    <strong>Important:</strong> Your order will be marked as pending until payment is verified. 
                    <br><br>
                    <strong>Bank Details:</strong><br>
                    Bank Name: Demo Bank Tanzania<br>
                    Account: 1234567890<br>
                    Reference: <?php echo htmlspecialchars($order['order_number']); ?><br>
                    Amount: <?php echo CURRENCY_SYMBOL; ?> <?php echo format_price($order['total_amount']); ?>
                </div>

            <?php elseif ($order['payment_method'] === 'cash_on_delivery'): ?>
                <div class="alert alert-success">
                    <strong>Order Confirmed!</strong> Pay the driver when your order arrives.
                    <br><br>
                    <strong>Amount Due:</strong> <?php echo CURRENCY_SYMBOL; ?> <?php echo format_price($order['total_amount']); ?>
                </div>
            <?php endif; ?>

            <button type="submit" class="btn btn-success" style="width: 100%; font-size: 16px; padding: 15px; margin-top: 20px;">
                <?php echo $order['payment_method'] === 'cash_on_delivery' ? 'Confirm Order' : 'Process Payment'; ?>
            </button>

            <a href="<?php echo SITE_URL; ?>checkout.php" class="btn btn-primary" style="width: 100%; text-align: center; display: block; margin-top: 10px;">
                Back to Checkout
            </a>
        </form>

        <div style="margin-top: 30px; padding: 20px; background: #f0f8ff; border-radius: 8px; border-left: 4px solid var(--info-color);">
            <h4 style="color: var(--primary-color); margin-bottom: 10px;">🔒 Security Notice</h4>
            <p style="font-size: 14px; color: #666;">
                This is a demonstration e-commerce platform. All transactions are simulated for testing purposes. 
                No real charges will be made. In production, this would integrate with real payment processors using PCI-DSS compliant methods.
            </p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
