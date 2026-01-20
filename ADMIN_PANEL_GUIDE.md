# 👨‍💼 ADMIN PANEL - COMPLETE GUIDE

Karibu sana! (Welcome!) This guide will help you access and use the admin panel to manage your e-commerce shop.

---

## 🔐 STEP 1: LOGIN TO ADMIN PANEL

### Go to Admin Login Page:
```
http://localhost/shop/admin/login.php
```

### Enter Credentials:
- **Username:** `admin`
- **Password:** `Admin@123`

### Click Login Button

You should now see the **Admin Dashboard** ✅

---

## 📊 ADMIN DASHBOARD (Home Page)

After logging in, you'll see:

```
┌────────────────────────────────────────┐
│  🛒 TanZed Shop - Admin Dashboard      │
│                                        │
│  Welcome, Administrator!       Logout  │
└────────────────────────────────────────┘

┌─── Admin Menu ────────────────────────┐
│  📊 Dashboard (You are here)          │
│  📦 Products                          │
│  🛒 Orders                            │
│  👥 Users                             │
│  💳 Payments                          │
│  🚪 Logout                            │
└───────────────────────────────────────┘

┌─── Statistics ────────────────────────┐
│  👥 Total Users:      [X]             │
│  📦 Total Products:   [X]             │
│  📋 Total Orders:     [X]             │
│  💰 Total Revenue:    [Amount TZS]    │
└───────────────────────────────────────┘

┌─── Recent Orders Table ───────────────┐
│  Order# | Customer | Amount | Status  │
│  ...    | ...      | ...    | ...     │
└───────────────────────────────────────┘
```

---

## 📦 MANAGE PRODUCTS

### Go to Products Page:
Click **📦 Products** in the left menu (or go to):
```
http://localhost/shop/admin/products.php
```

### You'll see two sections:

#### **SECTION 1: Add New Product**
```
┌─ Add New Product Form ───────────────┐
│  Product Name:     [text input]       │
│  Description:      [large text area]  │
│  Price:            [number input]     │
│  Stock Quantity:   [number input]     │
│  Category:         [text input]       │
│  SKU:              [text input]       │
│  [Add Product Button]                 │
└───────────────────────────────────────┘
```

#### **SECTION 2: Product List Table**
```
┌─ All Products ───────────────────────┐
│ ID | Name | Price | Stock | Actions  │
│ 1  | Smartphone | 899.99 | 25 | Edit Delete │
│ 2  | Headphones | 199.99 | 50 | Edit Delete │
│ ... | ... | ... | ... | ... |
└───────────────────────────────────────┘
```

---

## ➕ ADD A NEW PRODUCT

### Step-by-Step:

1. **Click on Products menu** or go to: `http://localhost/shop/admin/products.php`

2. **Fill in the form:**
   - **Product Name:** Name of the product (e.g., "Wireless Mouse")
   - **Description:** Detailed description (e.g., "High precision wireless mouse with 2.4GHz connectivity")
   - **Price:** How much it costs (e.g., 35.99)
   - **Stock Quantity:** How many you have (e.g., 50)
   - **Category:** Product category (e.g., "Electronics")
   - **SKU:** Product code (e.g., "MOUSE002")

3. **Example:**
   ```
   Product Name: Wireless Mouse
   Description: High precision wireless mouse with 2.4GHz connectivity, silent clicking, ergonomic design
   Price: 35.99
   Stock: 50
   Category: Electronics
   SKU: MOUSE002
   ```

4. **Click "Add Product" button**

5. **Success!** You should see: ✅ "Product added successfully!"

6. **New product appears in the table below**

---

## ✏️ EDIT A PRODUCT

### Step-by-Step:

1. **Go to Products:** `http://localhost/shop/admin/products.php`

2. **Find the product in the table**

3. **Click "Edit" button** next to the product

4. **Form will populate with current data**

5. **Change what you need:**
   - Product name
   - Description
   - Price
   - Stock quantity
   - Category
   - SKU

6. **Example - Change Price:**
   ```
   Old Price: 35.99
   New Price: 29.99
   ```

7. **Click "Save Changes" button**

8. **Success!** You should see: ✅ "Product updated successfully!"

---

## 🗑️ DELETE A PRODUCT

### Step-by-Step:

1. **Go to Products:** `http://localhost/shop/admin/products.php`

2. **Find the product in the table**

3. **Click "Delete" button** next to the product

4. **You may see a confirmation warning** (browser will ask "Are you sure?")

5. **Click "OK" to confirm deletion**

6. **Success!** Product removed from shop
   - ✅ "Product deleted successfully!"
   - Product disappears from table
   - Customers can no longer buy it

---

## 👥 MANAGE USERS (CUSTOMERS)

### Go to Users Page:
Click **👥 Users** in the left menu (or go to):
```
http://localhost/shop/admin/users.php
```

### You'll see:
```
┌─ All Customers ──────────────────────┐
│ ID | Name | Email | Phone | Joined   │
│ 1  | John Doe | john@... | +255... | Jan 16 │
│ 2  | Jane Smith | jane@... | +255... | Jan 16 │
│ ... | ... | ... | ... | ... |
└───────────────────────────────────────┘
```

### Customer Actions:
- **👁️ View** - Click customer name to see details and order history
- **🚫 Deactivate** - Disable customer account if needed

---

## 📋 MANAGE ORDERS

### Go to Orders Page:
Click **🛒 Orders** in the left menu (or go to):
```
http://localhost/shop/admin/orders.php
```

### You'll see:
```
┌─ All Orders ─────────────────────────┐
│ Order# | Customer | Total | Status   │
│ ORD-... | John Doe | 5000 TZS | Pending │
│ ORD-... | Jane Smith | 3500 TZS | Confirmed │
│ ... | ... | ... | ... |
└───────────────────────────────────────┘
```

### Update Order Status:

1. **Click on an order** to see details

2. **You'll see a dropdown:** Current Status

3. **Change status to:**
   - 🔴 **Pending** - Customer just ordered
   - 🟡 **Confirmed** - You confirmed the order
   - 🔵 **Processing** - You're preparing the order
   - 🟢 **Shipped** - Order sent to customer
   - ✅ **Delivered** - Customer received it
   - ❌ **Cancelled** - Order cancelled

4. **Click "Update Status"** button

---

## 💳 MANAGE PAYMENTS

### Go to Payments Page:
Click **💳 Payments** in the left menu (or go to):
```
http://localhost/shop/admin/payments.php
```

### You'll see:
```
┌─ Payment Transactions ────────────────┐
│ ID | Order # | Amount | Method | Status │
│ 1  | ORD-... | 5000 TZS | Stripe | Completed │
│ 2  | ORD-... | 3500 TZS | Mobile Money | Pending │
│ ... | ... | ... | ... | ... |
└───────────────────────────────────────┘
```

### Payment Methods Shown:
- 💳 **Stripe** - Credit/Debit card
- 📱 **Mobile Money** - M-Pesa, Airtel Money
- 🏦 **Bank Transfer** - Bank account
- 💵 **Cash on Delivery** - Pay when received

### Payment Statuses:
- ⏳ **Pending** - Payment waiting
- ✅ **Completed** - Payment received
- ❌ **Failed** - Payment failed

---

## 🔧 ADMIN PANEL FEATURES SUMMARY

| Feature | Location | What You Can Do |
|---------|----------|-----------------|
| 📊 Dashboard | /admin/dashboard.php | View statistics, recent orders |
| 📦 Products | /admin/products.php | Add, Edit, Delete products |
| 👥 Users | /admin/users.php | View customers, deactivate accounts |
| 📋 Orders | /admin/orders.php | View orders, update status |
| 💳 Payments | /admin/payments.php | View payment transactions |
| 🚪 Logout | Any page | Exit admin panel |

---

## 📝 PRODUCT MANAGEMENT EXAMPLE

### Scenario: You want to add a new product

**Product Details:**
- Name: "Portable Charger"
- Description: "20000mAh portable power bank with dual USB ports, fast charging technology"
- Price: 49.99 TZS
- Stock: 30 units
- Category: "Electronics"
- SKU: "POWER002"

### Steps:

1. **Login to admin:** `http://localhost/shop/admin/login.php`
   - Username: admin
   - Password: Admin@123

2. **Go to Products:** Click "📦 Products" menu

3. **Fill the form:**
   ```
   Product Name: Portable Charger
   Description: 20000mAh portable power bank with dual USB ports, fast charging technology
   Price: 49.99
   Stock: 30
   Category: Electronics
   SKU: POWER002
   ```

4. **Click "Add Product" button**

5. **See confirmation:** ✅ "Product added successfully!"

6. **Product now visible in customer shop:** `http://localhost/shop/products.php`

---

## 🔄 PRODUCT UPDATE EXAMPLE

### Scenario: Product is selling well, reduce price

**Original:** Price = 49.99 TZS
**New:** Price = 39.99 TZS

### Steps:

1. **Go to Products:** `http://localhost/shop/admin/products.php`

2. **Find "Portable Charger" in table**

3. **Click "Edit" button**

4. **Change price:**
   ```
   Price: 39.99  (was 49.99)
   ```

5. **Click "Save Changes" button**

6. **See confirmation:** ✅ "Product updated successfully!"

7. **Customers see new price:** `http://localhost/shop/products.php`

---

## 🗑️ PRODUCT DELETE EXAMPLE

### Scenario: Product is out of stock permanently

### Steps:

1. **Go to Products:** `http://localhost/shop/admin/products.php`

2. **Find product in table**

3. **Click "Delete" button**

4. **Confirm deletion when asked**

5. **See confirmation:** ✅ "Product deleted successfully!"

6. **Product removed from customer shop**

---

## ✨ QUICK REFERENCE - ADMIN URLS

| Page | URL |
|------|-----|
| Admin Login | `http://localhost/shop/admin/login.php` |
| Dashboard | `http://localhost/shop/admin/dashboard.php` |
| Manage Products | `http://localhost/shop/admin/products.php` |
| Manage Users | `http://localhost/shop/admin/users.php` |
| Manage Orders | `http://localhost/shop/admin/orders.php` |
| Manage Payments | `http://localhost/shop/admin/payments.php` |

---

## 🔐 SECURITY NOTES

⚠️ **Important:**
- Keep your admin password secret!
- Don't share admin credentials
- Change password if someone else knows it
- Log out when done (click "🚪 Logout")
- Only admins can access `/admin/` pages

---

## ❓ TROUBLESHOOTING

### "Admin panel not showing" (Page is blank)

1. **Check if you're logged in:**
   - Look at top right: "Welcome, Administrator!"
   - If not, go back to login

2. **Check browser console** (Press F12):
   - Look for red errors
   - Check if CSS loaded (style.css)

3. **Clear cache:**
   - Press Ctrl+Shift+Delete
   - Clear all data
   - Refresh page

### "Can't login to admin"

1. **Check credentials:**
   - Username: `admin` (not email)
   - Password: `Admin@123` (case sensitive)

2. **Check admin exists in database:**
   - Go to: `http://localhost/phpmyadmin/`
   - Click: `ecommerce_shop` → `admins` table
   - Should see 1 row with username: `admin`

3. **If missing, insert admin:**
   ```sql
   INSERT INTO admins (username, email, password, full_name, role) 
   VALUES ('admin', 'admin@tanzedshop.com', '$2y$10$K9Y8A4Zo2Z0F2K5G3X9Q7.L8M9N0P1Q2R3S4T5U6V7W8X9Y0Z1A2B3', 'Administrator', 'admin');
   ```

### "Products not showing in list"

1. **Check products exist:**
   - Go to: `http://localhost/phpmyadmin/`
   - Click: `ecommerce_shop` → `products` table
   - Should see sample products

2. **If empty, insert sample products:**
   - Follow the database setup guide
   - Run SQL to insert 10 sample products

### "Orders not showing"

1. **Create a test order first:**
   - Login as customer: `http://localhost/shop/login.php`
   - Add products to cart
   - Go to checkout
   - Complete order

2. **Then view in admin orders page**

---

## 🎓 ADMIN TASKS CHECKLIST

- [ ] Can login to admin panel
- [ ] Can see dashboard statistics
- [ ] Can view all products in list
- [ ] Can add new product
- [ ] Can edit product (name, price, stock)
- [ ] Can delete product
- [ ] Can view all customers
- [ ] Can view customer details
- [ ] Can view all orders
- [ ] Can update order status
- [ ] Can view all payments
- [ ] Can see payment methods and status
- [ ] Can logout from admin

---

## 🚀 YOU'RE READY!

You now have a fully functional admin panel to:
✅ Add new products
✅ Edit products (price, stock, details)
✅ Delete products
✅ View customers
✅ Manage orders
✅ Track payments
✅ View business statistics

**Start by logging in:** `http://localhost/shop/admin/login.php`

Karibu! (Welcome!) Enjoy managing your e-commerce shop! 🎉
