-- Ocean View Resort Database Schema

CREATE DATABASE IF NOT EXISTS ocean_view_db;
USE ocean_view_db;

-- Users Table (for staff login)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'STAFF'
);

-- Room Types Table
CREATE TABLE IF NOT EXISTS room_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    rate_per_night DECIMAL(10, 2) NOT NULL
);

-- Reservations Table
CREATE TABLE IF NOT EXISTS reservations (
    reservation_no VARCHAR(20) PRIMARY KEY,
    guest_name VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    contact_number VARCHAR(20) NOT NULL,
    room_type_id INT NOT NULL,
    check_in_date DATE NOT NULL,
    check_out_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (room_type_id) REFERENCES room_types(id)
);

-- Insert Dummy Data for Users (Password: admin123)
-- MD5 used here for simplicity in PHP, though password_hash() in PHP is recommended in production.
INSERT INTO users (username, password_hash, role) 
VALUES ('admin', MD5('admin123'), 'ADMIN')
ON DUPLICATE KEY UPDATE username=username;

-- Insert Dummy Data for Room Types
INSERT INTO room_types (name, rate_per_night) VALUES 
('Standard Room', 100.00),
('Deluxe Room', 150.00),
('Ocean View Suite', 250.00),
('Presidential Suite', 500.00)
ON DUPLICATE KEY UPDATE name=name;
