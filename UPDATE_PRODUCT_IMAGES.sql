-- =============================================
-- UPDATE SAMPLE PRODUCTS WITH IMAGE URLS
-- =============================================
-- This script adds placeholder image URLs to existing sample products
-- Run this in phpMyAdmin under ecommerce_shop database

UPDATE products SET image_url = 'images/products/placeholder1.png' WHERE id = 1;
UPDATE products SET image_url = 'images/products/placeholder2.png' WHERE id = 2;
UPDATE products SET image_url = 'images/products/placeholder3.png' WHERE id = 3;
UPDATE products SET image_url = 'images/products/placeholder4.png' WHERE id = 4;
UPDATE products SET image_url = 'images/products/placeholder5.png' WHERE id = 5;
UPDATE products SET image_url = 'images/products/placeholder6.png' WHERE id = 6;
UPDATE products SET image_url = 'images/products/placeholder7.png' WHERE id = 7;
UPDATE products SET image_url = 'images/products/placeholder8.png' WHERE id = 8;
UPDATE products SET image_url = 'images/products/placeholder9.png' WHERE id = 9;
UPDATE products SET image_url = 'images/products/placeholder10.png' WHERE id = 10;

-- Verify the update
SELECT id, name, image_url FROM products LIMIT 10;
