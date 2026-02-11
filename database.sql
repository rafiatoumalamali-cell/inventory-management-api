-- Database Schema for Inventory Management API
-- Author: rafiatou.ali
-- Date: 2026-02-11

-- Create database
CREATE DATABASE IF NOT EXISTS inventory_db;
USE inventory_db;

-- Create inventory table
CREATE TABLE IF NOT EXISTS inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    price DECIMAL(10, 2) NOT NULL,
    supplier VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data for testing
INSERT INTO inventory (name, category, quantity, price, supplier) VALUES
('Laptop Dell XPS 15', 'Electronics', 50, 1200.00, 'Tech Supplies Inc'),
('Office Chair Ergonomic', 'Furniture', 100, 150.00, 'Furniture World'),
('Wireless Mouse', 'Electronics', 200, 25.00, 'Tech Supplies Inc'),
('Standing Desk', 'Furniture', 30, 450.00, 'Furniture World'),
('USB-C Cable', 'Electronics', 500, 12.00, 'Cable Masters'),
('Notebook A4', 'Stationery', 1000, 3.50, 'Office Depot'),
('Printer HP LaserJet', 'Electronics', 25, 350.00, 'Tech Supplies Inc'),
('Whiteboard Marker Set', 'Stationery', 150, 8.00, 'Office Depot');
