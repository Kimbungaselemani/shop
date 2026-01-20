<?php
require_once 'includes/config.php';
$page_title = 'About Us';
?>

<?php include 'includes/header.php'; ?>

<div class="container" style="margin: 50px 0;">
    <h1 style="color: var(--primary-color); margin-bottom: 30px;">About <?php echo SITE_NAME; ?></h1>

    <div style="background: white; padding: 30px; border-radius: 8px; margin-bottom: 30px;">
        <h2 style="color: var(--primary-color); margin-bottom: 15px;">Our Story</h2>
        <p style="margin-bottom: 15px;">
            <?php echo SITE_NAME; ?> is a leading e-commerce platform in Tanzania, dedicated to providing customers with high-quality electronics and accessories at competitive prices. Founded with a mission to transform online shopping in East Africa, we have grown to become a trusted name in the industry.
        </p>
        <p style="margin-bottom: 15px;">
            We believe in empowering businesses and individuals by providing them with easy access to quality products and reliable delivery services.
        </p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin: 40px 0;">
        <div style="text-align: center;">
            <div style="font-size: 48px; margin-bottom: 15px;">✓</div>
            <h3 style="color: var(--primary-color); margin-bottom: 10px;">Quality Products</h3>
            <p>Carefully curated selection of premium electronics and accessories</p>
        </div>
        <div style="text-align: center;">
            <div style="font-size: 48px; margin-bottom: 15px;">🚀</div>
            <h3 style="color: var(--primary-color); margin-bottom: 10px;">Fast Delivery</h3>
            <p>Quick and reliable delivery across all regions of Tanzania</p>
        </div>
        <div style="text-align: center;">
            <div style="font-size: 48px; margin-bottom: 15px;">💰</div>
            <h3 style="color: var(--primary-color); margin-bottom: 10px;">Best Prices</h3>
            <p>Competitive pricing and regular special offers for our customers</p>
        </div>
        <div style="text-align: center;">
            <div style="font-size: 48px; margin-bottom: 15px;">🤝</div>
            <h3 style="color: var(--primary-color); margin-bottom: 10px;">Customer Support</h3>
            <p>24/7 dedicated support team ready to assist you</p>
        </div>
    </div>

    <div style="background: var(--light-gray); padding: 30px; border-radius: 8px; margin: 30px 0;">
        <h2 style="color: var(--primary-color); margin-bottom: 20px;">Our Values</h2>
        <ul style="margin-left: 20px;">
            <li style="margin-bottom: 15px;"><strong>Integrity:</strong> We operate with honesty and transparency in all our dealings</li>
            <li style="margin-bottom: 15px;"><strong>Quality:</strong> We commit to providing only the best products and services</li>
            <li style="margin-bottom: 15px;"><strong>Innovation:</strong> We continuously improve our platform and services</li>
            <li style="margin-bottom: 15px;"><strong>Customer Focus:</strong> Your satisfaction is our top priority</li>
            <li><strong>Sustainability:</strong> We care about our environment and community</li>
        </ul>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
