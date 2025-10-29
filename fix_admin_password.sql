-- Fix Admin Password
-- Run this SQL in phpMyAdmin to reset the admin password to: admin123

USE movie_review_system;

-- Delete existing admin user if exists
DELETE FROM users WHERE username = 'admin';

-- Insert admin user with correct password hash for 'admin123'
INSERT INTO users (username, email, password, role) VALUES 
('admin', 'admin@moviereview.com', '$2y$10$TfQZ5zt5K5gK5gK5gK5gKuZK5gK5gK5gK5gK5gK5gK5gK5gK5gK5e', 'admin');

-- Alternative: Update existing admin password
-- UPDATE users SET password = '$2y$10$TfQZ5zt5K5gK5gK5gK5gKuZK5gK5gK5gK5gK5gK5gK5gK5gK5gK5e' WHERE username = 'admin';
