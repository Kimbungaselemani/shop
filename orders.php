<?php
require_once 'includes/config.php';
require_once 'includes/status_helper.php';

$page_title = 'My Orders';

if (!is_user_logged_in()) {
    redirect(SITE_URL . 'login.php');
}

$user_id = $_SESSION['user_id'];

// Get user orders
$orders = [];
$result = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY order_date DESC");
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}
?>

<?php include 'includes/header.php'; ?>

<div class="container" style="margin: 50px 0;">
    <h1 style="color: var(--primary-color); margin-bottom: 30px;">My Orders</h1>

    <?php if (!empty($orders)): ?>
        <?php foreach ($orders as $order): ?>
            <div style="background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; border-left: 5px solid var(--secondary-color);">
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 20px;">
                    <div>
                        <p style="color: #999; font-size: 12px; text-transform: uppercase;">Order Number</p>
                        <p style="font-weight: bold; color: var(--primary-color);"><?php echo htmlspecialchars($order['order_number']); ?></p>
                    </div>
                    <div>
                        <p style="color: #999; font-size: 12px; text-transform: uppercase;">Order Date</p>
                        <p style="font-weight: bold;"><?php echo date('F d, Y', strtotime($order['order_date'])); ?></p>
                    </div>
                    <div>
                        <p style="color: #999; font-size: 12px; text-transform: uppercase;">Total Amount</p>
                        <p style="font-weight: bold; color: var(--secondary-color);"><?php echo CURRENCY_SYMBOL; ?> <?php echo format_price($order['total_amount']); ?></p>
                    </div>
                    <div>
                        <p style="color: #999; font-size: 12px; text-transform: uppercase;">Status</p>
                        <?php 
                        $status_icon = '';
                        $status_bg = '';
                        $status_text = '';
                        
                        switch($order['order_status']) {
                            case 'pending':
                                $status_icon = '⏳';
                                $status_bg = '#FF6B6B';
                                $status_text = 'Pending';
                                break;
                            case 'confirmed':
                                $status_icon = '✅';
                                $status_bg = '#4CAF50';
                                $status_text = 'Confirmed';
                                break;
                            case 'processing':
                                $status_icon = '⚙️';
                                $status_bg = '#2196F3';
                                $status_text = 'Processing';
                                break;
                            case 'shipped':
                                $status_icon = '📦';
                                $status_bg = '#FF9800';
                                $status_text = 'Shipped';
                                break;
                            case 'delivered':
                                $status_icon = '🚚';
                                $status_bg = '#4CAF50';
                                $status_text = 'Delivered';
                                break;
                            case 'cancelled':
                                $status_icon = '❌';
                                $status_bg = '#F44336';
                                $status_text = 'Cancelled';
                                break;
                            default:
                                $status_icon = '📋';
                                $status_bg = '#9C27B0';
                                $status_text = ucfirst(str_replace('_', ' ', $order['order_status']));
                        }
                        ?>
                        <p style="display: inline-block; padding: 8px 12px; border-radius: 5px; background: <?php echo $status_bg; ?>; color: white; font-weight: bold; font-size: 14px;">
                            <?php echo $status_icon; ?> <?php echo $status_text; ?>
                        </p>
                    </div>
                </div>
                <div style="margin-top: 15px;">
                    <a href="<?php echo SITE_URL; ?>order_confirmation.php?order_id=<?php echo $order['id']; ?>" class="btn btn-small btn-primary">View Details</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="alert alert-info">
            You haven't placed any orders yet. <a href="<?php echo SITE_URL; ?>products.php">Start shopping</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
