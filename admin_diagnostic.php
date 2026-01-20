<?php
require_once 'includes/config.php';

echo "<h2>🔍 Admin Login Diagnostic</h2>";
echo "<hr>";

// Check 1: Database connection
echo "<h3>1. Database Connection</h3>";
try {
    $test = $conn->query("SELECT 1");
    echo "✅ Database connected successfully<br><br>";
} catch (Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br><br>";
    exit;
}

// Check 2: Admin table exists
echo "<h3>2. Admin Table</h3>";
$result = $conn->query("SHOW TABLES LIKE 'admins'");
if ($result->num_rows > 0) {
    echo "✅ Admins table exists<br><br>";
} else {
    echo "❌ Admins table does not exist<br><br>";
    exit;
}

// Check 3: Admin user exists
echo "<h3>3. Check Admin User</h3>";
$result = $conn->query("SELECT * FROM admins");
echo "Total admins in database: " . $result->num_rows . "<br>";

if ($result->num_rows > 0) {
    echo "✅ Admin user(s) found<br><br>";
    
    echo "<table border='1' cellpadding='10' style='width:100%; margin-top: 10px;'>";
    echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Full Name</th><th>Active</th><th>Password Hash</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td><strong>" . $row['username'] . "</strong></td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . $row['full_name'] . "</td>";
        echo "<td>" . ($row['is_active'] ? "✅ Yes" : "❌ No") . "</td>";
        echo "<td style='word-break: break-all; font-size: 11px;'>" . substr($row['password'], 0, 50) . "...</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "❌ NO ADMIN USER FOUND!<br>";
    echo "You need to insert admin user into database.<br><br>";
    
    echo "<h4>✅ Solution: Insert Admin User</h4>";
    echo "<p>Run this SQL in phpMyAdmin:</p>";
    echo "<pre style='background: #f0f0f0; padding: 10px; overflow-x: auto;'>";
    echo "INSERT INTO admins (username, email, password, full_name, role, is_active) <br>";
    echo "VALUES ('admin', 'admin@tanzedshop.com', '$" . "2y$10$K9Y8A4Zo2Z0F2K5G3X9Q7.L8M9N0P1Q2R3S4T5U6V7W8X9Y0Z1A2B3', 'Administrator', 'admin', 1);<br>";
    echo "</pre>";
}

echo "<hr>";

// Check 4: Test password verification
echo "<h3>4. Test Login Credentials</h3>";
$admin = $conn->query("SELECT * FROM admins WHERE username = 'admin'")->fetch_assoc();

if ($admin) {
    echo "Admin found: " . $admin['username'] . "<br>";
    echo "Admin email: " . $admin['email'] . "<br>";
    echo "Admin active: " . ($admin['is_active'] ? "Yes ✅" : "No ❌") . "<br>";
    echo "Password hash exists: " . (!empty($admin['password']) ? "Yes ✅" : "No ❌") . "<br><br>";
    
    $test_password = "Admin@123";
    $hash_matches = password_verify($test_password, $admin['password']);
    
    echo "Testing password: '<strong>Admin@123</strong>'<br>";
    echo "Password matches hash: " . ($hash_matches ? "✅ YES" : "❌ NO") . "<br><br>";
    
    if (!$hash_matches) {
        echo "<strong>⚠️ Password mismatch!</strong><br>";
        echo "The stored password hash does not match 'Admin@123'<br><br>";
    }
} else {
    echo "❌ Admin user 'admin' not found in database<br>";
}

echo "<hr>";

// Check 5: Verify is_active flag
echo "<h3>5. Admin Status Check</h3>";
$admin = $conn->query("SELECT * FROM admins WHERE username = 'admin' AND is_active = 1")->fetch_assoc();

if ($admin) {
    echo "✅ Admin user is active and can login<br>";
} else {
    $admin_inactive = $conn->query("SELECT * FROM admins WHERE username = 'admin'")->fetch_assoc();
    if ($admin_inactive) {
        echo "❌ Admin user found but is INACTIVE (is_active = 0)<br>";
        echo "Fix: UPDATE admins SET is_active = 1 WHERE username = 'admin';<br>";
    }
}

echo "<hr>";

// Check 6: Session test
echo "<h3>6. PHP Session Status</h3>";
echo "Session status: " . (session_status() === PHP_SESSION_ACTIVE ? "✅ Active" : "❌ Inactive") . "<br>";
echo "Session ID: " . session_id() . "<br>";

echo "<hr>";

// Check 7: Config.php test
echo "<h3>7. Configuration Test</h3>";
echo "SITE_NAME: " . SITE_NAME . "<br>";
echo "SITE_URL: " . SITE_URL . "<br>";
echo "Database: " . DB_NAME . "<br>";

echo "<hr>";

echo "<h3>✅ Next Steps:</h3>";
echo "<ol>";
echo "<li>If admin exists and password is ✅, try <a href='" . SITE_URL . "admin/login.php'>clicking here to login</a></li>";
echo "<li>If admin doesn't exist, copy the SQL above and run it in phpMyAdmin</li>";
echo "<li>If password shows ❌, you need to update the password hash</li>";
echo "<li>If admin is inactive, run: UPDATE admins SET is_active = 1 WHERE username = 'admin';</li>";
echo "</ol>";

echo "<br><br>";
echo "<a href='" . SITE_URL . "admin/login.php' class='btn btn-primary' style='padding: 10px 20px; background: var(--primary-color); color: white; text-decoration: none; border-radius: 5px;'>← Back to Admin Login</a>";
?>
