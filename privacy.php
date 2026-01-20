<?php
require_once 'includes/config.php';
$page_title = 'Privacy Policy';
?>

<?php include 'includes/header.php'; ?>

<div class="container" style="margin: 50px 0;">
    <h1 style="color: var(--primary-color); margin-bottom: 30px;">Privacy Policy</h1>

    <div style="background: white; padding: 30px; border-radius: 8px; max-width: 900px;">
        <p style="font-size: 14px; color: #666; margin-bottom: 20px;"><strong>Last Updated:</strong> January 16, 2026</p>

        <h2 style="color: var(--primary-color); margin: 30px 0 15px;">1. Introduction</h2>
        <p>Welcome to <?php echo SITE_NAME; ?> ("we", "us", "our", or "Company"). We are committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website and use our services.</p>

        <h2 style="color: var(--primary-color); margin: 30px 0 15px;">2. Information We Collect</h2>
        <h3>2.1 Information You Provide</h3>
        <ul style="margin: 10px 0 20px 20px;">
            <li>Name, email address, and contact information</li>
            <li>Billing and shipping addresses</li>
            <li>Payment information (processed securely)</li>
            <li>Account credentials</li>
            <li>Communication preferences</li>
            <li>Support requests and correspondence</li>
        </ul>

        <h3>2.2 Information Collected Automatically</h3>
        <ul style="margin: 10px 0 20px 20px;">
            <li>Browser type and version</li>
            <li>IP address and location data</li>
            <li>Device information</li>
            <li>Usage data and analytics</li>
            <li>Cookies and tracking technologies</li>
        </ul>

        <h2 style="color: var(--primary-color); margin: 30px 0 15px;">3. How We Use Your Information</h2>
        <p>We use the information we collect to:</p>
        <ul style="margin: 10px 0 20px 20px;">
            <li>Process and fulfill your orders</li>
            <li>Provide customer support</li>
            <li>Send transactional communications</li>
            <li>Improve our website and services</li>
            <li>Comply with legal obligations</li>
            <li>Prevent fraud and enhance security</li>
        </ul>

        <h2 style="color: var(--primary-color); margin: 30px 0 15px;">4. Data Security</h2>
        <p>We implement industry-standard security measures to protect your personal information, including:</p>
        <ul style="margin: 10px 0 20px 20px;">
            <li>SSL/TLS encryption for data transmission</li>
            <li>Secure password hashing (bcrypt)</li>
            <li>Regular security audits</li>
            <li>Limited access to personal data</li>
            <li>PCI DSS compliance for payment processing</li>
        </ul>

        <h2 style="color: var(--primary-color); margin: 30px 0 15px;">5. Your Rights</h2>
        <p>Under applicable privacy laws, you have the right to:</p>
        <ul style="margin: 10px 0 20px 20px;">
            <li>Access your personal information</li>
            <li>Correct inaccurate data</li>
            <li>Request deletion of your data</li>
            <li>Opt-out of marketing communications</li>
            <li>Data portability</li>
        </ul>

        <h2 style="color: var(--primary-color); margin: 30px 0 15px;">6. Contact Us</h2>
        <p>If you have questions about this Privacy Policy, please contact us:</p>
        <p>
            <strong><?php echo SITE_NAME; ?></strong><br>
            Email: <?php echo ADMIN_EMAIL; ?><br>
            Location: Tanzania
        </p>

        <h2 style="color: var(--primary-color); margin: 30px 0 15px;">7. Changes to This Policy</h2>
        <p>We may update this Privacy Policy from time to time. We will notify you of any significant changes by posting the new Privacy Policy on our website.</p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
