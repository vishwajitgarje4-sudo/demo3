-- database.sql - Run this in phpMyAdmin or MySQL to create the database and tables

CREATE DATABASE IF NOT EXISTS kisan2;
USE kisan2;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    contact_number VARCHAR(20),
    location TEXT,
    role ENUM('farmer', 'merchant') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Messages table
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX (sender_id, receiver_id)
);

-- Products table (for farmers)
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_name VARCHAR(100) NOT NULL,
    category VARCHAR(50),
    price DECIMAL(10,2),
    unit VARCHAR(20),
    quantity VARCHAR(50),
    description TEXT,
    image_path VARCHAR(255),
    status ENUM('available', 'sold') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Sample data (optional - uncomment to add sample users)
-- INSERT INTO users (full_name, email, password, contact_number, location, role) VALUES
-- ('Farmer Ramesh', 'ramesh@example.com', '$2y$10$YourHashedPasswordHere', '9876543210', 'Pune, India', 'farmer'),
-- ('Merchant Suresh', 'suresh@example.com', '$2y$10$YourHashedPasswordHere', '9876543211', 'Mumbai, India', 'merchant');