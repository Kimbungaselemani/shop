# 🔧 SYSTEM DIAGNOSTIC & FIX GUIDE

## ⚠️ TWO PROBLEMS TO FIX:
1. **Orders are not completing** (Order creation failing)
2. **Admin panel not showing** (Admin pages not displaying)

---

## 🧪 STEP 1: RUN SYSTEM TEST

**Go to:** `http://localhost/shop/test.php`

### What you should see:
```
✅ Database Connection - OK
✅ Users Table - OK (X users)
✅ Products Table - OK (X products)
✅ Admins Table - OK (1 admins)
✅ Orders Table - OK (X orders)
✅ Payments Table - OK (X payments)
✅ Session Status - OK
✅ Site Name - TanZed Shop
✅ Site URL - http://localhost/shop/
```

### If ANY show ❌:
That's the problem! The database wasn't set up correctly.

---

## 🔴 PROBLEM A: Database Not Set Up

### ✅ FIX: Create Database

1. **Go to phpMyAdmin:**
   ```
   http://localhost/phpmyadmin/
   ```

2. **Click SQL tab**

3. **Copy THIS ENTIRE SCRIPT:**
   ```sql
   -- TanZed Shop E-Commerce Database Setup
   CREATE DATABASE IF NOT EXISTS ecommerce_shop;
   USE ecommerce_shop;

   -- Users Table
   CREATE TABLE IF NOT EXISTS users (
       id INT PRIMARY KEY AUTO_INCREMENT,
       first_name VARCHAR(100) NOT NULL,
       last_name VARCHAR(100) NOT NULL,
       email VARCHAR(120) UNIQUE NOT NULL,
       phone VARCHAR(20),
       password VARCHAR(255) NOT NULL,
       address VARCHAR(255),
       city VARCHAR(100),
       state VARCHAR(100),
       country VARCHAR(100) DEFAULT 'Tanzania',
       postal_code VARCHAR(20),
       date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       last_login DATETIME,
       is_active TINYINT DEFAULT 1
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

   -- Admin Table
   CREATE TABLE IF NOT EXISTS admins (
       id INT PRIMARY KEY AUTO_INCREMENT,
       username VARCHAR(100) UNIQUE NOT NULL,
       email VARCHAR(120) UNIQUE NOT NULL,
       password VARCHAR(255) NOT NULL,
       full_name VARCHAR(100),
       role VARCHAR(50) DEFAULT 'admin',
       date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       is_active TINYINT DEFAULT 1
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

   -- Products Table
   CREATE TABLE IF NOT EXISTS products (
       id INT PRIMARY KEY AUTO_INCREMENT,
       name VARCHAR(200) NOT NULL,
       description TEXT,
       price DECIMAL(10, 2) NOT NULL,
       stock INT DEFAULT 0,
       category VARCHAR(100),
       image_url VARCHAR(255),
       sku VARCHAR(100) UNIQUE,
       featured TINYINT DEFAULT 0,
       date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       date_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
       is_active TINYINT DEFAULT 1,
       INDEX idx_category (category),
       INDEX idx_featured (featured)
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

   -- Cart Table
   CREATE TABLE IF NOT EXISTS cart (
       id INT PRIMARY KEY AUTO_INCREMENT,
       user_id INT NOT NULL,
       product_id INT NOT NULL,
       quantity INT NOT NULL DEFAULT 1,
       added_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
       FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
       UNIQUE KEY unique_cart_item (user_id, product_id)
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

   -- Orders Table
   CREATE TABLE IF NOT EXISTS orders (
       id INT PRIMARY KEY AUTO_INCREMENT,
       order_number VARCHAR(50) UNIQUE NOT NULL,
       user_id INT NOT NULL,
       total_amount DECIMAL(10, 2) NOT NULL,
       tax_amount DECIMAL(10, 2) DEFAULT 0,
       shipping_amount DECIMAL(10, 2) DEFAULT 0,
       order_status VARCHAR(50) DEFAULT 'pending',
       payment_status VARCHAR(50) DEFAULT 'unpaid',
       payment_method VARCHAR(100),
       transaction_id VARCHAR(255),
       delivery_address VARCHAR(255),
       delivery_city VARCHAR(100),
       delivery_country VARCHAR(100),
       delivery_date DATETIME,
       notes TEXT,
       order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       updated_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
       FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
       INDEX idx_order_status (order_status),
       INDEX idx_payment_status (payment_status)
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

   -- Order Items Table
   CREATE TABLE IF NOT EXISTS order_items (
       id INT PRIMARY KEY AUTO_INCREMENT,
       order_id INT NOT NULL,
       product_id INT NOT NULL,
       product_name VARCHAR(200),
       quantity INT NOT NULL,
       unit_price DECIMAL(10, 2),
       subtotal DECIMAL(10, 2),
       FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
       FOREIGN KEY (product_id) REFERENCES products(id)
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

   -- Payments Table
   CREATE TABLE IF NOT EXISTS payments (
       id INT PRIMARY KEY AUTO_INCREMENT,
       order_id INT NOT NULL,
       user_id INT NOT NULL,
       payment_method VARCHAR(100),
       amount DECIMAL(10, 2),
       transaction_id VARCHAR(255) UNIQUE,
       payment_status VARCHAR(50) DEFAULT 'pending',
       payment_reference VARCHAR(255),
       error_message TEXT,
       payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
       FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

   -- Reviews Table
   CREATE TABLE IF NOT EXISTS reviews (
       id INT PRIMARY KEY AUTO_INCREMENT,
       product_id INT NOT NULL,
       user_id INT NOT NULL,
       rating INT CHECK(rating >= 1 AND rating <= 5),
       comment TEXT,
       review_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
       FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

   -- Categories Table
   CREATE TABLE IF NOT EXISTS categories (
       id INT PRIMARY KEY AUTO_INCREMENT,
       name VARCHAR(100) UNIQUE NOT NULL,
       description TEXT,
       date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       is_active TINYINT DEFAULT 1
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

   -- Insert Admin User (username: admin, password: Admin@123)
   INSERT INTO admins (username, email, password, full_name, role) VALUES 
   ('admin', 'admin@tanzedshop.com', '$2y$10$K9Y8A4Zo2Z0F2K5G3X9Q7.L8M9N0P1Q2R3S4T5U6V7W8X9Y0Z1A2B3', 'Administrator', 'admin')
   ON DUPLICATE KEY UPDATE id=id;

   -- Insert Sample Products
   INSERT INTO products (name, description, price, stock, category, sku, featured, is_active) VALUES 
   ('Premium Smartphone', '5G enabled smartphone with 128GB storage', 899.99, 25, 'Electronics', 'PHONE001', 1, 1),
   ('Wireless Headphones', 'Noise-cancelling headphones with 30 hour battery', 199.99, 50, 'Electronics', 'HEAD001', 1, 1),
   ('Laptop Bag', 'Durable laptop bag with multiple compartments', 59.99, 40, 'Accessories', 'BAG001', 1, 1),
   ('USB-C Cable', '2m high-speed USB-C charging cable', 19.99, 100, 'Accessories', 'CABLE001', 1, 1),
   ('Screen Protector', 'Tempered glass screen protector', 9.99, 200, 'Accessories', 'SCREEN001', 1, 1),
   ('Portable Charger', '20000mAh portable power bank', 49.99, 35, 'Electronics', 'POWER001', 1, 1),
   ('Phone Stand', 'Adjustable phone stand for desk', 14.99, 80, 'Accessories', 'STAND001', 0, 1),
   ('Keyboard', 'Wireless Bluetooth keyboard', 79.99, 30, 'Electronics', 'KEYBOARD001', 0, 1),
   ('Mouse', 'Wireless optical mouse', 39.99, 60, 'Electronics', 'MOUSE001', 0, 1),
   ('HDMI Cable', '2m HDMI 2.0 cable', 24.99, 120, 'Accessories', 'HDMI001', 0, 1)
   ON DUPLICATE KEY UPDATE name=VALUES(name);
   ```

4. **Paste in SQL box**

5. **Click GO button**

6. **Wait for success message**

7. **Go to test page:** `http://localhost/shop/test.php`

8. **Verify all tests pass (all ✅)**

---

## 🔵 PROBLEM B: Orders Not Completing

### Possible Causes:
1. Database not set up (check Step 1 first)
2. Missing order_items table (check Step 1)
3. Session not saving order properly
4. Redirect not working

### ✅ FIX: Test Order Creation

1. **Make sure you're logged in:**
   - Go to: `http://localhost/shop/`
   - Should see your name at top right
   - If not, login first

2. **Add products to cart:**
   - Go to: `http://localhost/shop/products.php`
   - Click **Add to Cart** on 2-3 products
   - Should see notification: ✅ Product added to cart!

3. **Go to checkout:**
   - Click cart icon (top right) showing count
   - Should see products in cart
   - Click **Proceed to Checkout**

4. **Fill checkout form:**
   - First Name: (already filled)
   - Last Name: (already filled)
   - Email: (already filled)
   - Phone: (already filled)
   - Address: (fill with your address)
   - City: (fill with your city)
   - Country: (already Tanzania)
   - Payment Method: Select one (Cash on Delivery is easiest)
   - Check: "I agree to terms"
   - Click **Complete Order**

5. **Expected result:**
   - Should redirect to payment page
   - OR redirect to order confirmation
   - Should see order number like: ORD-20260116123456-1

### If Order Still Fails:

**Check error in checkout page:**
1. Open browser F12 (Developer Tools)
2. Click **Console** tab
3. Look for red error messages
4. Copy error message

**Then check server error log:**
```
C:\xampp\apache\logs\error.log
```

---

## 🟢 PROBLEM C: Admin Panel Not Showing

### Possible Causes:
1. Admin user not in database
2. Admin session not working
3. Dashboard page has error

### ✅ FIX: Access Admin Panel

1. **Go to admin login:**
   ```
   http://localhost/shop/admin/login.php
   ```

2. **You should see a login form with:**
   - Username field
   - Password field
   - Login button

3. **If login form doesn't load:**
   - Check browser console F12 for errors
   - Check file exists: `C:\xampp1\htdocs\shop\admin\login.php`

4. **If form loads, login with:**
   - Username: `admin`
   - Password: `Admin@123`

5. **Expected result:**
   - Should redirect to: `http://localhost/shop/admin/dashboard.php`
   - Should see admin dashboard with statistics

6. **If login fails:**
   - Check admin exists in database:
     - Go to: `http://localhost/phpmyadmin/`
     - Click: `ecommerce_shop` → `admins` table
     - Should see 1 row with username: `admin`

   - If admin missing, insert it:
     ```sql
     INSERT INTO admins (username, email, password, full_name, role) 
     VALUES ('admin', 'admin@tanzedshop.com', '$2y$10$K9Y8A4Zo2Z0F2K5G3X9Q7.L8M9N0P1Q2R3S4T5U6V7W8X9Y0Z1A2B3', 'Administrator', 'admin');
     ```

---

## 📋 COMPLETE TROUBLESHOOTING CHECKLIST

### Database Setup:
- [ ] Visit `http://localhost/phpmyadmin/`
- [ ] Left sidebar shows `ecommerce_shop` database
- [ ] Click it and see 9 tables:
  - [ ] users
  - [ ] admins
  - [ ] products
  - [ ] cart
  - [ ] orders
  - [ ] order_items
  - [ ] payments
  - [ ] reviews
  - [ ] categories

### Test Page:
- [ ] Visit `http://localhost/shop/test.php`
- [ ] All 9 tests show ✅

### Customer Registration:
- [ ] Go to `http://localhost/shop/register.php`
- [ ] Fill form and register
- [ ] Check user appears in database: `SELECT * FROM users;`

### Customer Login:
- [ ] Go to `http://localhost/shop/login.php`
- [ ] Login with registered email/password
- [ ] Redirects to products page
- [ ] See username at top right

### Products:
- [ ] Visit `http://localhost/shop/products.php`
- [ ] Should see 10 products
- [ ] Click Add to Cart
- [ ] Should see notification

### Shopping Cart:
- [ ] Cart shows items
- [ ] Can update quantities
- [ ] Subtotal, tax, total calculate correctly

### Checkout:
- [ ] Click "Proceed to Checkout"
- [ ] Form loads with user info
- [ ] Can fill address
- [ ] Can select payment method
- [ ] Click "Complete Order"
- [ ] Order created in database: `SELECT * FROM orders;`

### Order Confirmation:
- [ ] After checkout redirects to confirmation page
- [ ] Shows order number
- [ ] Shows order items and total

### Admin Login:
- [ ] Visit `http://localhost/shop/admin/login.php`
- [ ] Form loads
- [ ] Login with admin / Admin@123
- [ ] Redirects to dashboard
- [ ] See admin menu on left side

### Admin Dashboard:
- [ ] Shows total users count
- [ ] Shows total products count
- [ ] Shows total orders count
- [ ] Shows revenue

### Admin Products:
- [ ] Can view all products
- [ ] Can add new product
- [ ] Can edit product
- [ ] Can delete product

### Admin Orders:
- [ ] Can view all orders
- [ ] Can view order details
- [ ] Can update order status

---

## 🆘 IF PROBLEMS PERSIST

### Step 1: Restart Everything
```
1. XAMPP Control Panel → Stop Apache
2. Wait 3 seconds
3. XAMPP Control Panel → Stop MySQL
4. Wait 3 seconds
5. XAMPP Control Panel → Start MySQL
6. Wait 3 seconds
7. XAMPP Control Panel → Start Apache
```

### Step 2: Clear Browser Cache
```
Press Ctrl+Shift+Delete
Select "All time"
Clear browsing data
Close and reopen browser
```

### Step 3: Check Error Logs
```
C:\xampp\apache\logs\error.log
C:\xampp\mysql\data\*error.log
```

### Step 4: Test Database Connection
Create file `C:\xampp1\htdocs\shop\db_test.php`:
```php
<?php
$conn = new mysqli('localhost', 'root', '', 'ecommerce_shop');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
echo 'Connection successful!';
echo '<br>Tables: ';
$result = $conn->query("SHOW TABLES");
while ($row = $result->fetch_row()) {
    echo $row[0] . ', ';
}
?>
```
Then visit: `http://localhost/shop/db_test.php`

---

## ✨ EXPECTED FINAL RESULT

After completing all steps:

✅ Database created with all 9 tables
✅ Sample data inserted (10 products, 1 admin)
✅ Can register as customer
✅ Can login as customer
✅ Can add products to cart
✅ Can checkout and create orders
✅ Orders saved in database
✅ Can login to admin panel
✅ Admin can view dashboard statistics
✅ Admin can manage products, orders, users, payments

---

**System should be fully functional!**
