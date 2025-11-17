-- ============================================
-- Complete Database Setup for Vaulto
-- Resource Management System
-- ============================================
-- Drop existing database and create fresh
DROP DATABASE IF EXISTS resource_management;
CREATE DATABASE resource_management;
USE resource_management;

-- ============================================
-- Users Table
-- Stores user authentication information
-- ============================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Categories Table
-- User-created categories for organizing items
-- ============================================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Storage Table
-- Stores links, attachments, and text items
-- ============================================
CREATE TABLE storage (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NULL,
    title VARCHAR(255) NOT NULL,
    content_type ENUM('link', 'attachment', 'text') NOT NULL DEFAULT 'attachment',
    file_name TEXT NULL,
    file_path TEXT NULL,
    file_size BIGINT NULL,
    file_type TEXT NULL,
    link_url TEXT NULL,
    text_content TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Indexes for Performance
-- ============================================
CREATE INDEX idx_storage_user_id ON storage(user_id);
CREATE INDEX idx_storage_category_id ON storage(category_id);
CREATE INDEX idx_storage_content_type ON storage(content_type);
CREATE INDEX idx_storage_created_at ON storage(created_at);
CREATE INDEX idx_users_username ON users(username);
CREATE INDEX idx_categories_name ON categories(name);

-- ============================================
-- Insert Dummy Test User
-- ============================================
-- Username: admin
-- Password: admin123
INSERT INTO users (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- ============================================
-- Database Setup Complete
-- ============================================
-- Test Login Credentials:
-- Username: admin
-- Password: admin123
-- 
-- Next Steps:
-- 1. Login with the test account
-- 2. Create categories in the Categories page
-- 3. Add items in the Storage page
-- 
-- Notes:
-- - Categories are created manually by users
-- - No default categories included
-- - Files stored in uploads/[user_id]/ folder
-- - Only file metadata stored in database
-- ============================================
