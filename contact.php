<?php
require_once 'includes/config.php';
$page_title = 'Contact Us';
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(escape_string($_POST['name'] ?? ''));
    $email = trim(escape_string($_POST['email'] ?? ''));
    $subject = trim(escape_string($_POST['subject'] ?? ''));
    $message = trim(escape_string($_POST['message'] ?? ''));

    if (empty($name)) $error = 'Name is required';
    elseif (empty($email)) $error = 'Email is required';
    elseif (empty($subject)) $error = 'Subject is required';
    elseif (empty($message)) $error = 'Message is required';
    else {
        // In production, this would send an email
        // For demo purposes, we'll just show a success message
        $success = 'Thank you for your message. We will get back to you soon!';
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container" style="margin: 50px 0;">
    <h1 style="color: var(--primary-color); margin-bottom: 30px;">Contact Us</h1>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
        <div>
            <h2 style="color: var(--primary-color); margin-bottom: 20px;">Get in Touch</h2>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="name">Name *</label>
                    <input type="text" id="name" name="name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="subject">Subject *</label>
                    <input type="text" id="subject" name="subject" required>
                </div>

                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" rows="5" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
            </form>
        </div>

        <div>
            <h2 style="color: var(--primary-color); margin-bottom: 20px;">Contact Information</h2>
            
            <div style="background: var(--light-gray); padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                <h3 style="color: var(--primary-color); margin-bottom: 10px;">📧 Email</h3>
                <p><?php echo ADMIN_EMAIL; ?></p>
            </div>

            <div style="background: var(--light-gray); padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                <h3 style="color: var(--primary-color); margin-bottom: 10px;">📍 Address</h3>
                <p>Dar es Salaam<br>Tanzania</p>
            </div>

            <div style="background: var(--light-gray); padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                <h3 style="color: var(--primary-color); margin-bottom: 10px;">⏰ Business Hours</h3>
                <p>Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 10:00 AM - 4:00 PM<br>Sunday: Closed</p>
            </div>

            <div style="background: var(--light-gray); padding: 20px; border-radius: 8px;">
                <h3 style="color: var(--primary-color); margin-bottom: 10px;">💬 Live Chat</h3>
                <p>Available during business hours</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
