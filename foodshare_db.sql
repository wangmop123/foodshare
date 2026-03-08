


-- Create database
CREATE DATABASE IF NOT EXISTS foodshare_db;
USE foodshare_db;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'donor', 'receiver') NOT NULL DEFAULT 'receiver',
    phone VARCHAR(20),
    address TEXT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Food items table
CREATE TABLE food_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    category VARCHAR(50) NOT NULL,
    quantity VARCHAR(50) NOT NULL,
    description TEXT,
    expiry_date DATE NOT NULL,
    donor_id INT NOT NULL,
    status ENUM('available', 'claimed', 'expired') DEFAULT 'available',
    admin_approved BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Food requests table
CREATE TABLE food_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    food_item_id INT NOT NULL,
    receiver_id INT NOT NULL,
    requested_quantity VARCHAR(50) NOT NULL,
    urgency ENUM('low', 'medium', 'high') DEFAULT 'medium',
    status ENUM('pending', 'approved', 'rejected', 'completed') DEFAULT 'pending',
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (food_item_id) REFERENCES food_items(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert default admin user (password: admin123)
INSERT INTO users (name, email, password, role, status) 
VALUES ('Admin User', 'admin@fda.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active');

-- Insert sample donor (password: donor123)
INSERT INTO users (name, email, password, role, phone, status) 
VALUES ('John Donor', 'donor@fda.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'donor', '1234567890', 'active');

-- Insert sample receiver (password: receiver123)
INSERT INTO users (name, email, password, role, phone, status) 
VALUES ('Jane Receiver', 'receiver@fda.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'receiver', '0987654321', 'active');




-- Add new columns to food_items table
ALTER TABLE food_items ADD COLUMN donor_name VARCHAR(100);
ALTER TABLE food_items ADD COLUMN donor_address TEXT;

-- Update existing records
UPDATE food_items f
JOIN users u ON f.donor_id = u.id
SET f.donor_name = u.name, f.donor_address = u.address;
 
-- Create notifications table if not exists
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `message` TEXT NOT NULL,
  `type` ENUM('donation', 'request', 'system') NOT NULL,
  `is_read` BOOLEAN DEFAULT FALSE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- Add receiver contact info to food_requests table
ALTER TABLE food_requests 
ADD COLUMN receiver_phone VARCHAR(20),
ADD COLUMN receiver_address TEXT;



-- Fix all table issues
SET FOREIGN_KEY_CHECKS=0;

-- Create notifications table if not exists
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `message` TEXT NOT NULL,
  `type` ENUM('donation', 'request', 'system') NOT NULL DEFAULT 'system',
  `is_read` BOOLEAN DEFAULT FALSE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- Add columns to food_items table if not exists
ALTER TABLE `food_items` 
ADD COLUMN IF NOT EXISTS `donor_name` VARCHAR(100),
ADD COLUMN IF NOT EXISTS `donor_address` TEXT,
ADD COLUMN IF NOT EXISTS `donor_phone` VARCHAR(20),
ADD COLUMN IF NOT EXISTS `pickup_time` VARCHAR(100);

-- Add columns to food_requests table if not exists
ALTER TABLE `food_requests` 
ADD COLUMN IF NOT EXISTS `receiver_phone` VARCHAR(20),
ADD COLUMN IF NOT EXISTS `receiver_address` TEXT;

-- Update existing records
UPDATE `food_items` f
JOIN `users` u ON f.donor_id = u.id
SET f.donor_name = u.name,
    f.donor_address = COALESCE(u.address, ''),
    f.donor_phone = COALESCE(u.phone, '')
WHERE f.donor_name IS NULL;

UPDATE `food_requests` fr
JOIN `users` u ON fr.receiver_id = u.id
SET fr.receiver_phone = COALESCE(u.phone, ''),
    fr.receiver_address = COALESCE(u.address, '')
WHERE fr.receiver_phone IS NULL;

SET FOREIGN_KEY_CHECKS=1;





-- Make sure food_requests table has receiver contact info
ALTER TABLE food_requests 
ADD COLUMN IF NOT EXISTS receiver_phone VARCHAR(20),
ADD COLUMN IF NOT EXISTS receiver_address TEXT;

-- Add updated_at column to food_items table
ALTER TABLE food_items 
ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

DELETE FROM food_requests WHERE receiver_phone LIKE '%WaiWai%' OR message LIKE '%WaiWai%' OR receiver_name LIKE '%WaiWai%';

SELECT * FROM food_requests ORDER BY id DESC LIMIT 10;

-- Add location columns to food_items table
ALTER TABLE `food_items` 
ADD COLUMN `pickup_latitude` DECIMAL(10,8) NULL AFTER `donor_address`,
ADD COLUMN `pickup_longitude` DECIMAL(11,8) NULL AFTER `pickup_latitude`;

-- Add location columns to food_requests table
ALTER TABLE `food_requests` 
ADD COLUMN `delivery_latitude` DECIMAL(10,8) NULL AFTER `receiver_address`,
ADD COLUMN `delivery_longitude` DECIMAL(11,8) NULL AFTER `delivery_latitude`;