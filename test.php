<?php
require_once 'includes/config.php';

// This is a test page to verify everything is working
$test_results = array();

// Test 1: Database Connection
try {
    $test = $conn->query("SELECT 1");
    $test_results['Database Connection'] = '✅ OK';
} catch (Exception $e) {
    $test_results['Database Connection'] = '❌ FAILED - ' . $e->getMessage();
}

// Test 2: Users Table
try {
    $result = $conn->query("SELECT COUNT(*) as count FROM users");
    if ($result) {
        $row = $result->fetch_assoc();
        $test_results['Users Table'] = '✅ OK (' . $row['count'] . ' users)';
    }
} catch (Exception $e) {
    $test_results['Users Table'] = '❌ FAILED';
}

// Test 3: Products Table
try {
    $result = $conn->query("SELECT COUNT(*) as count FROM products");
    if ($result) {
        $row = $result->fetch_assoc();
        $test_results['Products Table'] = '✅ OK (' . $row['count'] . ' products)';
    }
} catch (Exception $e) {
    $test_results['Products Table'] = '❌ FAILED';
}

// Test 4: Admins Table
try {
    $result = $conn->query("SELECT COUNT(*) as count FROM admins");
    if ($result) {
        $row = $result->fetch_assoc();
        $test_results['Admins Table'] = '✅ OK (' . $row['count'] . ' admins)';
    }
} catch (Exception $e) {
    $test_results['Admins Table'] = '❌ FAILED';
}

// Test 5: Orders Table
try {
    $result = $conn->query("SELECT COUNT(*) as count FROM orders");
    if ($result) {
        $row = $result->fetch_assoc();
        $test_results['Orders Table'] = '✅ OK (' . $row['count'] . ' orders)';
    }
} catch (Exception $e) {
    $test_results['Orders Table'] = '❌ FAILED';
}

// Test 6: Payments Table
try {
    $result = $conn->query("SELECT COUNT(*) as count FROM payments");
    if ($result) {
        $row = $result->fetch_assoc();
        $test_results['Payments Table'] = '✅ OK (' . $row['count'] . ' payments)';
    }
} catch (Exception $e) {
    $test_results['Payments Table'] = '❌ FAILED';
}

// Test 7: Session
$test_results['Session Status'] = session_status() === PHP_SESSION_ACTIVE ? '✅ OK' : '❌ FAILED';

// Test 8: SITE_NAME
$test_results['Site Name'] = SITE_NAME . ' ✅';

// Test 9: SITE_URL
$test_results['Site URL'] = SITE_URL . ' ✅';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Test - TanZed Shop</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 10px;
            padding: 40px;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        .test-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #eee;
            font-size: 16px;
        }
        .test-item:last-child {
            border-bottom: none;
        }
        .test-label {
            font-weight: bold;
            color: #333;
        }
        .test-status {
            text-align: right;
            font-weight: bold;
        }
        .status-ok {
            color: #28a745;
        }
        .status-fail {
            color: #dc3545;
        }
        .buttons {
            margin-top: 30px;
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }
        a, button {
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: all 0.3s;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-primary:hover {
            background: #764ba2;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
        .btn-success {
            background: #28a745;
            color: white;
        }
        .btn-success:hover {
            background: #218838;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 System Health Check</h1>
        
        <?php 
        $all_ok = true;
        foreach ($test_results as $test => $result) {
            if (strpos($result, '❌') !== false) {
                $all_ok = false;
                break;
            }
        }
        
        if ($all_ok):
        ?>
            <div class="alert alert-info">
                ✅ All systems are operational! Your TanZed Shop is ready to use.
            </div>
        <?php else: ?>
            <div class="alert alert-danger">
                ⚠️ Some systems are not working. Please check your database setup and configuration.
            </div>
        <?php endif; ?>

        <div>
            <?php foreach ($test_results as $test => $result): ?>
                <div class="test-item">
                    <span class="test-label"><?php echo $test; ?></span>
                    <span class="test-status <?php echo (strpos($result, '✅') !== false) ? 'status-ok' : 'status-fail'; ?>">
                        <?php echo $result; ?>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="buttons">
            <a href="<?php echo SITE_URL; ?>" class="btn-primary">🏠 Go to Home</a>
            <a href="<?php echo SITE_URL; ?>products.php" class="btn-primary">📦 View Products</a>
            <a href="<?php echo SITE_URL; ?>login.php" class="btn-secondary">👤 Login</a>
            <a href="<?php echo SITE_URL; ?>register.php" class="btn-secondary">✏️ Register</a>
            <a href="<?php echo SITE_URL; ?>admin/login.php" class="btn-success">⚙️ Admin</a>
        </div>

        <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 5px; font-size: 12px; color: #666;">
            <p><strong>Next Steps:</strong></p>
            <ul style="margin: 10px 0 0 20px;">
                <li>If all tests pass ✅, you can <a href="<?php echo SITE_URL; ?>register.php" style="color: #667eea;">register</a> as a customer</li>
                <li>Or <a href="<?php echo SITE_URL; ?>admin/login.php" style="color: #667eea;">login to admin</a> with: admin / Admin@123</li>
                <li>If tests fail ❌, run the SQL setup from DATABASE_SETUP_GUIDE.md</li>
            </ul>
        </div>
    </div>
</body>
</html>
