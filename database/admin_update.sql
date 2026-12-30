-- ==========================================================
-- Admin Panel Database Update for Laravel 10 Organic E-Commerce
-- Run this AFTER importing schema_and_seed.sql
-- ==========================================================

-- 1. Add is_admin column to users table
ALTER TABLE `users`
ADD COLUMN `is_admin` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1=Admin, 0=Customer' AFTER `pincode`;

-- 2. Insert Default Admin User
-- Login Email: admin@example.com
-- Login Password: password
INSERT INTO `users` (`name`, `email`, `phone`, `address`, `city`, `pincode`, `is_admin`, `password`)
VALUES (
    'Super Admin',
    'admin@example.com',
    '9876543210',
    'Head Office, Main Grain Market Road',
    'Hisar',
    '125001',
    1,
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
)
ON DUPLICATE KEY UPDATE `is_admin` = 1;
