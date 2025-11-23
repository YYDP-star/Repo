-- =====================================
-- Netstrix Database Configuration
-- =====================================

-- 1. Create Database
CREATE DATABASE IF NOT EXISTS netstrix CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE netstrix;

-- =====================================
-- 2. Users Table (optional for admin/login)
-- =====================================
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  email VARCHAR(100),
  role ENUM('admin','user') DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample admin
INSERT INTO users (username, password, email, role)
VALUES ('admin', SHA2('admin123',256), 'admin@netstrix.com', 'admin');

-- =====================================
-- 3. Services Table
-- =====================================
CREATE TABLE IF NOT EXISTS services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample Services
INSERT INTO services (name, description) VALUES
('IT Consulting', 'Expert guidance for your business IT infrastructure.'),
('Cloud Solutions', 'Secure and scalable cloud computing services.'),
('Cybersecurity', 'Protect your business with our security solutions.');

-- =====================================
-- 4. Products Table
-- =====================================
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) DEFAULT 0.00,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample Products
INSERT INTO products (name, description, price) VALUES
('Laptop', 'High-performance laptop', 1200.00),
('Networking Router', 'Fast and secure router', 250.00),
('Cloud Hosting Package', 'Affordable cloud hosting', 50.00);

-- =====================================
-- 5. Jobs Table
-- =====================================
CREATE TABLE IF NOT EXISTS jobs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(100) NOT NULL,
  description TEXT,
  location VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample Jobs
INSERT INTO jobs (title, description, location) VALUES
('IT Support Engineer', 'Provide IT support for clients', 'New York'),
('Network Administrator', 'Manage networking infrastructure', 'San Francisco');

-- =====================================
-- 6. Activities Table
-- =====================================
CREATE TABLE IF NOT EXISTS activities (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT,
  folder VARCHAR(255) NOT NULL,  -- folder where images are stored
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample Activities
INSERT INTO activities (name, description, folder) VALUES
('Annual Tech Conference 2024', 'Our team showcased Netstrix IT solutions at the International Tech Conference.', 'activities/conference'),
('CSR Program - IT for Schools', 'Donating IT equipment to schools and training students.', 'activities/csr'),
('Team Building Workshop', 'Strengthening collaboration and innovation within our team.', 'activities/teambuilding');

