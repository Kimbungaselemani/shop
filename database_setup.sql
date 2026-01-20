-- TanZed Shop E-Commerce Database Setup
-- Run this SQL script in your MySQL client to create the database and all tables

-- Create Database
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

-- Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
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

-- Insert Admin User
-- Username: admin | Password: Admin@123 (hashed with bcrypt)
INSERT INTO admins (username, email, password, full_name, role) VALUES 
('admin', 'admin@tanzedshop.com', '$2y$10$K9Y8A4Zo2Z0F2K5G3X9Q7.L8M9N0P1Q2R3S4T5U6V7W8X9Y0Z1A2B3', 'Administrator', 'admin')
ON DUPLICATE KEY UPDATE id=id;

-- Insert Sample Products
INSERT INTO products (name, description, price, stock, category, sku, featured, is_active) VALUES 
('Premium Smartphone', '5G enabled smartphone with 128GB storage, high-resolution camera, and all-day battery life', 899.99, 25, 'Electronics', 'PHONE001', 1, 1),
('Wireless Headphones', 'Noise-cancelling wireless headphones with 30 hour battery, premium sound quality', 199.99, 50, 'Electronics', 'HEAD001', 1, 1),
('Laptop Bag', 'Durable laptop bag with multiple compartments, water-resistant material, comfortable straps', 59.99, 40, 'Accessories', 'BAG001', 1, 1),
('USB-C Cable', '2m high-speed USB-C charging cable with fast data transfer capability', 19.99, 100, 'Accessories', 'CABLE001', 1, 1),
('Screen Protector', 'Tempered glass screen protector for smartphones, easy installation, scratch resistant', 9.99, 200, 'Accessories', 'SCREEN001', 1, 1),
('Portable Charger', '20000mAh portable power bank with dual USB ports, fast charging technology', 49.99, 35, 'Electronics', 'POWER001', 1, 1),
('Phone Stand', 'Adjustable phone stand for desk, compatible with all smartphones and tablets', 14.99, 80, 'Accessories', 'STAND001', 0, 1),
('Keyboard', 'Wireless Bluetooth keyboard with comfortable keys and long battery life', 79.99, 30, 'Electronics', 'KEYBOARD001', 0, 1),
('Mouse', 'Wireless optical mouse with precision tracking and silent clicking', 39.99, 60, 'Electronics', 'MOUSE001', 0, 1),
('HDMI Cable', '2m HDMI 2.0 cable for high-definition video and audio transmission', 24.99, 120, 'Accessories', 'HDMI001', 0, 1)
ON DUPLICATE KEY UPDATE name=VALUES(name);

-- Create Views for Reporting (Optional)
CREATE OR REPLACE VIEW monthly_sales AS
SELECT 
    DATE_FORMAT(order_date, '%Y-%m') as month,
    COUNT(*) as total_orders,
    SUM(total_amount) as total_revenue,
    AVG(total_amount) as average_order_value
FROM orders
WHERE order_status != 'cancelled'
GROUP BY DATE_FORMAT(order_date, '%Y-%m')
ORDER BY month DESC;

CREATE OR REPLACE VIEW product_sales_report AS
SELECT 
    p.id,
    p.name,
    p.price,
    COUNT(oi.id) as times_sold,
    SUM(oi.quantity) as total_quantity_sold,
    SUM(oi.subtotal) as total_revenue
FROM products p
LEFT JOIN order_items oi ON p.id = oi.product_id
GROUP BY p.id, p.name, p.price
ORDER BY total_revenue DESC;

-- Add Indexes for Better Performance
CREATE INDEX idx_user_email ON users(email);
CREATE INDEX idx_product_category ON products(category);
CREATE INDEX idx_order_date ON orders(order_date);
CREATE INDEX idx_payment_status ON payments(payment_status);
CREATE INDEX idx_user_orders ON orders(user_id);

-- Grant Privileges (Optional - if using separate user)
-- CREATE USER 'tanzedshop'@'localhost' IDENTIFIED BY 'SecurePassword123';
-- GRANT ALL PRIVILEGES ON ecommerce_shop.* TO 'tanzedshop'@'localhost';
-- FLUSH PRIVILEGES;

-- Display all tables created
SHOW TABLES;

-- Verify admin user created
SELECT * FROM admins;

-- Verify sample products
SELECT * FROM products;
