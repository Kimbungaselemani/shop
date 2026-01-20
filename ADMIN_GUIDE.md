# 🔐 ADMIN PANEL GUIDE - TanZed Shop

## 📍 ADMIN PANEL KO WAPI? (Where is the Admin Panel?)

**Admin Panel URL:**
```
http://localhost/shop/admin/login.php
```

---

## 🔑 ADMIN LOGIN CREDENTIALS

**Username:** `admin`
**Password:** `Admin@123`

---

## 📋 ADMIN PANEL FEATURES

### 1. **Dashboard** 
**URL:** `http://localhost/shop/admin/dashboard.php`

Ukubwa (View):
- Total Users (Jumla ya Watumiaji)
- Total Products (Jumla ya Bidhaa)
- Total Orders (Jumla ya Amri)
- Total Revenue (Jumla ya Mapato)
- Recent Orders (Amri za Karibuni)
- Low Stock Products (Bidhaa zenye Staki Chache)

---

### 2. **Products Management** 
**URL:** `http://localhost/shop/admin/products.php`

Matendo (Actions):
- ➕ Add New Product (Ongeza Bidhaa Mpya)
- ✏️ Edit Product (Hariri Bidhaa)
- 🗑️ Delete Product (Futa Bidhaa)
- 👁️ View All Products (Tazama Bidhaa Zote)

**Product Fields:**
- Product Name (Jina la Bidhaa)
- Description (Maelezo)
- Price (Bei)
- Stock Quantity (Idadi ya Staki)
- Category (Kategoria)
- SKU (Nambari ya Bidhaa)
- Featured (Bidhaa Maalum)

---

### 3. **Orders Management**
**URL:** `http://localhost/shop/admin/orders.php`

Matendo (Actions):
- 👁️ View All Orders (Tazama Amri Zote)
- 🔍 View Order Details (Tazama Maelezo ya Amri)
- 📝 Update Order Status (Badilisha Hali ya Amri)

**Order Statuses:**
- 🔴 Pending (Inakubali)
- 🟡 Confirmed (Imethibitishwa)
- 🔵 Processing (Inachagua)
- 🟢 Shipped (Imechukuliwa)
- ✅ Delivered (Imewasili)
- ❌ Cancelled (Imeghairiwa)

---

### 4. **Users Management**
**URL:** `http://localhost/shop/admin/users.php`

Matendo (Actions):
- 👁️ View All Customers (Tazama Wateja Wote)
- 📊 View Customer Details (Tazama Maelezo ya Mteja)
- 🚫 Deactivate User (Kasisha Mteja)

**User Information:**
- Name (Jina)
- Email
- Phone (Simu)
- Address (Anwani)
- Registration Date (Tarehe ya Usajili)

---

### 5. **Payments Management**
**URL:** `http://localhost/shop/admin/payments.php`

Matendo (Actions):
- 💰 View All Payments (Tazama Malipo Yote)
- 🔍 View Payment Details (Tazama Maelezo ya Malipo)
- 📊 Payment Statistics (Takwimu za Malipo)

**Payment Methods:**
- 💳 Stripe Card (Kadi ya Stripe)
- 📱 Mobile Money (Pesa za Simu)
- 🏦 Bank Transfer (Kumathia Benki)
- 💵 Cash on Delivery (Pesa Kupokea)

**Payment Statuses:**
- ⏳ Pending (Inasubiri)
- ✅ Completed (Imekamilika)
- ❌ Failed (Imeshindwa)

---

## 🚀 HOW TO ACCESS ADMIN PANEL

### Step 1: Go to Admin Login Page
```
http://localhost/shop/admin/login.php
```

### Step 2: Enter Credentials
- Username: **admin**
- Password: **Admin@123**

### Step 3: Click Login Button
- Should see Admin Dashboard

### Step 4: Navigate Using Menu (Left Sidebar)
```
📊 Dashboard
├─ 📦 Products
├─ 📋 Orders
├─ 👥 Users
├─ 💰 Payments
└─ 🚪 Logout
```

---

## 📝 ADMIN TASKS GUIDE

### Add a New Product
1. Go to: **Products** menu
2. Click: **+ Add New Product** button
3. Fill in:
   - Product Name (Jina)
   - Description (Maelezo)
   - Price (Bei)
   - Stock (Staki)
   - Category (Kategoria)
   - Featured (Bidhaa Maalum) - Yes/No
4. Click: **Add Product** button

### Edit Product
1. Go to: **Products** menu
2. Find product in list
3. Click: **Edit** button
4. Update fields
5. Click: **Save Changes** button

### Delete Product
1. Go to: **Products** menu
2. Find product in list
3. Click: **Delete** button
4. Confirm deletion

### View Orders
1. Go to: **Orders** menu
2. See all customer orders
3. Click order number to see details
4. View customer info, products, payment status

### Update Order Status
1. Go to: **Orders** menu
2. Click on order
3. See dropdown: **Current Status**
4. Select new status:
   - Pending → Confirmed → Processing → Shipped → Delivered
5. Click: **Update Status** button

### View Customers
1. Go to: **Users** menu
2. See all registered customers
3. Click customer name to see details
4. View order history, contact info

### View Payments
1. Go to: **Payments** menu
2. See all payment transactions
3. View payment method, amount, status
4. View payment date and order number

---

## 🔐 ADMIN SECURITY NOTES

⚠️ **Important:**
- Keep your admin password secret
- Don't share login credentials
- Change password regularly (if feature available)
- Admin only - don't give to customers

---

## ❓ ADMIN PANEL NOT SHOWING?

### If you get error when accessing admin:

1. **Check database:**
   - Go to: `http://localhost/phpmyadmin/`
   - Click: `ecommerce_shop` → `admins` table
   - Should see 1 row with username: `admin`

2. **If admin user missing, insert it:**
   ```sql
   INSERT INTO admins (username, email, password, full_name, role) 
   VALUES ('admin', 'admin@tanzedshop.com', '$2y$10$K9Y8A4Zo2Z0F2K5G3X9Q7.L8M9N0P1Q2R3S4T5U6V7W8X9Y0Z1A2B3', 'Administrator', 'admin');
   ```

3. **Try login again:**
   - Username: admin
   - Password: Admin@123

---

## 📊 ADMIN DASHBOARD QUICK STATS

The admin dashboard shows:

```
┌─────────────────────────────────────┐
│  📊 ADMIN DASHBOARD                 │
├─────────────────────────────────────┤
│  👥 Total Users:     [Count]        │
│  📦 Total Products:  [Count]        │
│  📋 Total Orders:    [Count]        │
│  💰 Total Revenue:   [Amount TZS]   │
│  ⏳ Pending Orders:  [Count]        │
│  ⚠️  Low Stock Items: [Count]       │
└─────────────────────────────────────┘
```

---

## 🎓 ADMIN PANEL TEST CHECKLIST

After database setup, test admin panel:

- [ ] Can access: `http://localhost/shop/admin/login.php`
- [ ] Login form loads
- [ ] Can login with: admin / Admin@123
- [ ] Dashboard shows statistics
- [ ] Can view products list
- [ ] Can view orders list
- [ ] Can view customers list
- [ ] Can view payments list
- [ ] Can add new product
- [ ] Can edit product
- [ ] Can delete product
- [ ] Can update order status
- [ ] Can logout

---

## 🚪 LOGOUT

To logout from admin panel:
1. Click menu: **Logout** (or username at top)
2. Should redirect to: `http://localhost/shop/`

---

## 💡 TIPS

- **Change default password:** Edit `includes/config.php` and insert new admin with bcrypt password
- **Multiple admins:** Just insert more rows in `admins` table
- **Backup data:** Export database from phpMyAdmin regularly
- **View reports:** Use admin statistics for business insights

---

**Admin Panel Ready! 🎉**
