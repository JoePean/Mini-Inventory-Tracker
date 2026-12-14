CREATE DATABASE IF NOT EXISTS mini_inventory
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE mini_inventory;

CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    status ENUM('In Stock', 'Low Stock', 'Out of Stock') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Optional sample records. Run this INSERT only once to avoid duplicates.
INSERT INTO items (name, category, quantity, status) VALUES
('Iphone 16', 'Electronics', 10, 'In Stock'),
('Wireless Mouse', 'Accessories', 3, 'Low Stock'),
('Bluetooth Keyboard', 'Accessories', 0, 'Out of Stock'),
('Samsung TV', 'Electronics', 8, 'In Stock'),
('USB-C Cable', 'Accessories', 2, 'Low Stock');
