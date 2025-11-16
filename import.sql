-- SQL Import File for Madras Masala Database
-- This file sets up the necessary tables for the web application
-- Run this in MySQL to create the database and tables

-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS madras_masal;
USE madras_masal;

-- Users table for registration and login
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Add is_admin column to users table if not exists
ALTER TABLE users
ADD COLUMN IF NOT EXISTS is_admin TINYINT(1) DEFAULT 0;

-- Products table for menu items
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    category VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table for completed purchases
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Insert sample products based on image files
INSERT INTO products (name, description, price, image, category) VALUES
('Biriyani', 'Spicy and flavorful rice dish', 150.00, 'biriyani.jpg', 'Main Course'),
('Dosa', 'Crispy South Indian crepe', 50.00, 'dosa.jpg', 'Breakfast'),
('Idli', 'Steamed rice cakes', 40.00, 'idli.jpg', 'Breakfast'),
('Vada', 'Crispy lentil donuts', 30.00, 'vada.jpg', 'Snacks'),
('Pongal', 'Comforting rice and lentil porridge', 60.00, 'pongal.jpg', 'Breakfast'),
('Uttapam', 'Thick pancake with toppings', 70.00, 'uttapam.jpg', 'Breakfast'),
('Puri', 'Deep-fried bread', 40.00, 'puri.jpg', 'Breakfast'),
('Sambar Rice', 'Rice with lentil vegetable stew', 80.00, 'sambar rice.jpg', 'Main Course'),
('Lemon Rice', 'Tangy rice dish', 60.00, 'lemonrice.jpg', 'Main Course'),
('Curd Rice', 'Cooling yogurt rice', 50.00, 'curd rice.jpg', 'Main Course'),
('Coffee', 'South Indian filter coffee', 20.00, 'coffee.jpg', 'Beverages'),
('Tea', 'Masala tea', 15.00, 'tea.jpg', 'Beverages'),
('Lassi', 'Sweet yogurt drink', 30.00, 'lassi.jpg', 'Beverages'),
('Buttermilk', 'Spiced buttermilk', 25.00, 'buttermilk.jpg', 'Beverages');
