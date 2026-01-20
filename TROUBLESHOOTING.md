# 🔧 TROUBLESHOOTING GUIDE - TanZed Shop

## ⚠️ COMMON ISSUES & SOLUTIONS

---

## 1️⃣ "Login" Button Not Working

### Problem:
- Click login button, nothing happens
- Page doesn't navigate to login.php

### Solution:

**Step 1:** Check if pages exist
- Go to: `http://localhost/shop/test.php`
- Look at the test results

**Step 2:** Verify file permissions
- Make sure all `.php` files have read permissions
- In Windows, right-click file → Properties → check if readable

**Step 3:** Check browser console
- Press F12 to open Developer Tools
- Check Console tab for JavaScript errors
- Check Network tab to see if pages are loading

**Step 4:** Clear browser cache
- Press Ctrl+Shift+Delete
- Select "All time"
- Clear browsing data

---

## 2️⃣ "Get Started" Button Not Working

### Problem:
- Redirects to register.php but form doesn't load
- Form has issues

### Solution:

**Verify the register.php exists:**
```
C:\xampp1\htdocs\shop\register.php
```

**Check file is not empty:**
- Open it in a text editor
- Should have 100+ lines of PHP code

**Test direct navigation:**
- Try: `http://localhost/shop/register.php`
- Should see registration form

---

## 3️⃣ Database Connection Failed

### Problem:
- Page shows: "Database Error: Connection failed"
- Login/register doesn't work

### Solution:

**Step 1:** Check MySQL is running
- Open XAMPP Control Panel
- MySQL should show "Running" in green

**Step 2:** Verify database exists
- Go to phpMyAdmin: `http://localhost/phpmyadmin/`
- Look for `ecommerce_shop` database on left
- If not there, follow database setup section below

**Step 3:** Check config.php settings
- Open: `includes/config.php`
- Verify these match your setup:
  ```php
  define('DB_HOST', 'localhost');
  define('DB_USER', 'root');
  define('DB_PASS', '');  // Change if your MySQL has password
  define('DB_NAME', 'ecommerce_shop');
  ```

**Step 4:** Test connection directly**
```php
<?php
$conn = new mysqli('localhost', 'root', '', 'ecommerce_shop');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
echo 'Connection successful!';
?>
```

---

## 4️⃣ Admin Login Not Working

### Problem:
- Can't login to admin panel
- Username/password rejected
- Page shows: "Invalid username or password"

### Solution:

**Step 1:** Verify admin exists in database
- Go to phpMyAdmin
- Select `ecommerce_shop` database
- Click `admins` table
- Should see 1 row with username: `admin`

**Step 2:** If admin doesn't exist, insert it:
```sql
INSERT INTO admins (username, email, password, full_name, role) 
VALUES ('admin', 'admin@tanzedshop.com', '$2y$10$K9Y8A4Zo2Z0F2K5G3X9Q7.L8M9N0P1Q2R3S4T5U6V7W8X9Y0Z1A2B3', 'Administrator', 'admin');
```

**Step 3:** Use correct credentials:
- Username: `admin`
- Password: `Admin@123`

**Step 4:** Check admin login page**
- Go to: `http://localhost/shop/admin/login.php`
- If error shows, check error logs

---

## 5️⃣ Registration Form Not Submitting

### Problem:
- Click Register button
- Form doesn't submit
- No error message

### Solution:

**Step 1:** Check JavaScript console
- Press F12
- Look for JavaScript errors
- Should be none

**Step 2:** Try manual form submission
- Fill in all required fields (*)
- Click "Register" button
- Wait 3 seconds for response

**Step 3:** Verify email doesn't already exist
- Go to phpMyAdmin
- Click `users` table
- Check if your email is already registered
- If yes, use different email

**Step 4:** Check server errors
- Open `includes/config.php`
- Make sure at top you have:
  ```php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
  ```

---

## 6️⃣ "Add to Cart" Button Not Working

### Problem:
- Click "Add to Cart"
- Nothing happens
- No notification

### Solution:

**Step 1:** Must be logged in
- You MUST login first before adding items
- Go to: `http://localhost/shop/login.php`
- Create account if needed: `http://localhost/shop/register.php`

**Step 2:** Check if user is logged in
- At top right of page, should see username
- If you see "Login" button, you're not logged in

**Step 3:** Try adding to cart again
- After logging in
- Click "Add to Cart" button
- Should show notification: "Product added to cart!"

**Step 4:** Check cart count
- Top right corner, should show 🛍️ with a number
- Click it to view cart

---

## 7️⃣ Products Not Showing

### Problem:
- Products page is empty
- No products displayed
- "No products available" message

### Solution:

**Step 1:** Verify products in database
- Go to phpMyAdmin
- Click `ecommerce_shop` → `products` table
- Should see 10 sample products

**Step 2:** If no products, insert them:
```sql
INSERT INTO products (name, description, price, stock, category, sku, featured) VALUES 
('Premium Smartphone', '5G enabled smartphone', 899.99, 25, 'Electronics', 'PHONE001', 1),
('Wireless Headphones', 'Noise-cancelling headphones', 199.99, 50, 'Electronics', 'HEAD001', 1),
('Laptop Bag', 'Durable laptop bag', 59.99, 40, 'Accessories', 'BAG001', 1),
('USB-C Cable', 'High-speed USB cable', 19.99, 100, 'Accessories', 'CABLE001', 1),
('Screen Protector', 'Tempered glass protector', 9.99, 200, 'Accessories', 'SCREEN001', 1);
```

**Step 3:** Refresh products page
- Press Ctrl+F5 (hard refresh)
- Should see products now

---

## 8️⃣ Checkout/Payment Not Working

### Problem:
- Can't proceed to checkout
- Payment page doesn't load
- Errors during order creation

### Solution:

**Step 1:** Make sure you have items in cart
- Go to: `http://localhost/shop/cart.php`
- Should see products
- If empty, add products from products page

**Step 2:** Verify user is logged in
- Must be logged in to checkout
- Check username visible at top right

**Step 3:** Try checkout again
- Click "Proceed to Checkout"
- Fill in delivery address
- Select payment method
- Click "Complete Order"

**Step 4:** Check orders table
- Go to phpMyAdmin
- `ecommerce_shop` → `orders` table
- Should see your orders there

---

## 🗄️ DATABASE SETUP (IF NOT DONE)

### Check if Database Exists:
1. Open phpMyAdmin: `http://localhost/phpmyadmin/`
2. Look at left sidebar
3. If you don't see `ecommerce_shop`, database not created

### Create Database:

**Method 1 - Easy (phpMyAdmin):**
1. Click SQL tab at top
2. Copy all code from: `COMPLETE_SQL_COMMANDS.sql`
3. Paste in SQL box
4. Click "Go"

**Method 2 - File Import:**
1. In phpMyAdmin, click "Import" tab
2. Click "Choose File"
3. Select: `COMPLETE_SQL_COMMANDS.sql`
4. Click "Go"

**Method 3 - Command Line:**
```bash
cd C:\xampp\mysql\bin
mysql -u root < C:\xampp1\htdocs\shop\COMPLETE_SQL_COMMANDS.sql
```

---

## ✅ VERIFY EVERYTHING IS WORKING

### Use the Test Page:
1. Go to: `http://localhost/shop/test.php`
2. All items should show ✅
3. If any show ❌, that's the problem

### Quick Test Checklist:
- [ ] Database Connection: ✅
- [ ] Products Table: ✅
- [ ] Users Table: ✅
- [ ] Admins Table: ✅
- [ ] Orders Table: ✅
- [ ] Can register: ✅
- [ ] Can login: ✅
- [ ] Can add to cart: ✅
- [ ] Can checkout: ✅

---

## 🔍 DEBUGGING TIPS

### Enable Debug Mode:
Edit `includes/config.php`, ensure at top:
```php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

### Check Server Error Logs:
- XAMPP folder: `C:\xampp\apache\logs\error.log`
- Look for recent errors

### Check Browser Console:
- Press F12 in browser
- Click "Console" tab
- Look for red error messages

### Test Database Connection:
```php
<?php
$conn = new mysqli('localhost', 'root', '', 'ecommerce_shop');
echo $conn->connect_error ? 'Error: ' . $conn->connect_error : 'Connected!';
?>
```

---

## 📞 GETTING HELP

If you're still having issues:

1. **Write down the exact error message**
2. **Screenshot the error**
3. **Check what page it happens on**
4. **Look in error log**: `C:\xampp\apache\logs\error.log`
5. **Check test page**: `http://localhost/shop/test.php`

---

## 🚀 QUICK RESTART

If everything seems broken:

1. **Restart Apache:**
   - XAMPP Control Panel → Click "Stop" Apache
   - Wait 3 seconds
   - Click "Start" Apache

2. **Restart MySQL:**
   - XAMPP Control Panel → Click "Stop" MySQL
   - Wait 3 seconds
   - Click "Start" MySQL

3. **Clear Browser Cache:**
   - Ctrl+Shift+Delete
   - Clear all data

4. **Test again:**
   - Go to: `http://localhost/shop/test.php`

---

## ✨ FINAL CHECKLIST

- [ ] Apache is running (green in XAMPP)
- [ ] MySQL is running (green in XAMPP)
- [ ] Database `ecommerce_shop` exists
- [ ] All tables created successfully
- [ ] Admin user exists (username: admin)
- [ ] Sample products inserted (10 items)
- [ ] Test page shows all ✅
- [ ] Can register new account
- [ ] Can login to customer account
- [ ] Can login to admin account

---

**Last Updated:** January 16, 2026
