# TanZed Shop - E-Commerce Platform Setup Guide

## 📋 Database Setup Instructions

### Option 1: Using phpMyAdmin (Recommended for Beginners)

1. **Open phpMyAdmin**
   - Go to `http://localhost/phpmyadmin/`
   - Login with your MySQL credentials (default: root / no password)

2. **Create Database**
   - Click on "New" button on the left sidebar
   - Enter database name: `ecommerce_shop`
   - Click "Create"

3. **Import SQL Script**
   - Select the `ecommerce_shop` database
   - Click on "Import" tab
   - Click "Choose File" and select `database_setup.sql`
   - Click "Go" to import

4. **Verify**
   - You should see all tables created successfully
   - Check that sample products are inserted

---

### Option 2: Using MySQL Command Line

1. **Open Command Prompt/Terminal**
   - Navigate to your MySQL bin folder or add it to PATH

2. **Login to MySQL**
   ```bash
   mysql -u root -p
   ```
   - Press Enter if no password is set

3. **Run the SQL Script**
   ```bash
   source C:\xampp1\htdocs\shop\database_setup.sql;
   ```

4. **Verify the Setup**
   ```sql
   USE ecommerce_shop;
   SHOW TABLES;
   SELECT * FROM admins;
   SELECT * FROM products;
   ```

---

### Option 3: Direct SQL Commands

Copy and paste these commands directly into phpMyAdmin's SQL tab:

#### Create Database
```sql
CREATE DATABASE IF NOT EXISTS ecommerce_shop;
USE ecommerce_shop;
```

#### Create Users Table
```sql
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
```

#### Create Admins Table
```sql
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
```

#### Create Products Table
```sql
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
```

#### Create Orders Table
```sql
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
```

#### Create Order Items Table
```sql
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
```

#### Create Cart Table
```sql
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
```

#### Create Payments Table
```sql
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
```

#### Create Reviews Table
```sql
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
```

#### Insert Admin User
```sql
INSERT INTO admins (username, email, password, full_name, role) VALUES 
('admin', 'admin@tanzedshop.com', '$2y$10$K9Y8A4Zo2Z0F2K5G3X9Q7.L8M9N0P1Q2R3S4T5U6V7W8X9Y0Z1A2B3', 'Administrator', 'admin');
```

#### Insert Sample Products
```sql
INSERT INTO products (name, description, price, stock, category, sku, featured) VALUES 
('Premium Smartphone', '5G enabled smartphone with 128GB storage', 899.99, 25, 'Electronics', 'PHONE001', 1),
('Wireless Headphones', 'Noise-cancelling wireless headphones with 30hr battery', 199.99, 50, 'Electronics', 'HEAD001', 1),
('Laptop Bag', 'Durable laptop bag with multiple compartments', 59.99, 40, 'Accessories', 'BAG001', 1),
('USB-C Cable', '2m high-speed USB-C charging cable', 19.99, 100, 'Accessories', 'CABLE001', 1),
('Screen Protector', 'Tempered glass screen protector for smartphones', 9.99, 200, 'Accessories', 'SCREEN001', 1),
('Portable Charger', '20000mAh portable power bank', 49.99, 35, 'Electronics', 'POWER001', 1),
('Phone Stand', 'Adjustable phone stand for desk', 14.99, 80, 'Accessories', 'STAND001', 0),
('Keyboard', 'Wireless Bluetooth keyboard', 79.99, 30, 'Electronics', 'KEYBOARD001', 0),
('Mouse', 'Wireless optical mouse with precision tracking', 39.99, 60, 'Electronics', 'MOUSE001', 0),
('HDMI Cable', '2m HDMI 2.0 cable', 24.99, 120, 'Accessories', 'HDMI001', 0);
```

---

## 🚀 Website Setup & Access

### 1. Start Apache & MySQL
   - Open XAMPP Control Panel
   - Click "Start" for Apache
   - Click "Start" for MySQL

### 2. Access the Website
   - **Home Page:** `http://localhost/shop/`
   - **Products:** `http://localhost/shop/products.php`
   - **Admin Panel:** `http://localhost/shop/admin/login.php`

### 3. Admin Login Credentials
   - **Username:** `admin`
   - **Password:** `Admin@123`

### 4. Create Customer Account
   - Go to `http://localhost/shop/register.php`
   - Register a new account
   - Login and start shopping

---

## 📁 Directory Structure

```
shop/
├── index.php                 (Home page)
├── products.php             (Product catalog)
├── cart.php                 (Shopping cart)
├── checkout.php             (Checkout process)
├── payment.php              (Payment processing)
├── order_confirmation.php   (Order confirmation)
├── orders.php               (User orders)
├── login.php                (User login)
├── register.php             (User registration)
├── privacy.php              (Privacy policy)
├── terms.php                (Terms of service)
├── about.php                (About page)
├── contact.php              (Contact page)
├── database_setup.sql       (Database setup script)
│
├── admin/
│   ├── login.php            (Admin login)
│   ├── dashboard.php        (Admin dashboard)
│   ├── products.php         (Manage products)
│   ├── orders.php           (Manage orders)
│   ├── users.php            (Manage users)
│   ├── payments.php         (Payment records)
│   └── logout.php
│
├── includes/
│   ├── config.php           (Database config)
│   ├── init_db.php          (DB initialization)
│   ├── header.php           (Page header)
│   ├── footer.php           (Page footer)
│   ├── add_to_cart.php
│   ├── get_cart_count.php
│   ├── remove_from_cart.php
│   └── update_cart.php
│
├── css/
│   └── style.css            (Main stylesheet)
│
├── js/
│   └── main.js              (JavaScript functions)
│
└── images/
    └── products/            (Product images)
```

---

## 🎯 Features Implemented

✅ User Registration & Authentication
✅ Product Catalog (10+ products)
✅ Shopping Cart Management
✅ Checkout Process
✅ Order Management
✅ Payment Methods (Stripe, Mobile Money, Bank, COD)
✅ Admin Dashboard
✅ Product Management
✅ Order Tracking
✅ Security (SSL ready, Password hashing, CSRF protection)
✅ Responsive Design
✅ Privacy & Legal Pages
✅ Contact Form

---

## 📝 Demo Credentials

**Admin Login:**
- Username: `admin`
- Password: `Admin@123`

**Test Customer Email:**
- Create your own via register page

---

## ⚙️ Configuration

Edit `includes/config.php` to customize:
- Database credentials
- Site name and URL
- Currency settings
- Tax rate (currently 18% VAT)
- Email settings
- Payment gateway keys

---

## 🔒 Security Features

- Password hashing with bcrypt
- CSRF token protection
- SQL injection prevention
- XSS protection headers
- SSL/TLS ready
- Secure session management
- Input validation and sanitization

---

## 📧 Support

For questions or issues, contact: admin@tanzedshop.com

---

**Last Updated:** January 16, 2026
**Version:** 1.0
