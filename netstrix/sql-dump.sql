-- Create Database
CREATE DATABASE IF NOT EXISTS netstrix;
USE netstrix;

-- ---------------------------
-- Services Table
-- ---------------------------
DROP TABLE IF EXISTS services;
CREATE TABLE services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO services (name, description) VALUES
('IT Consulting', 'Expert advice to align IT with your business goals.'),
('Cloud Services', 'Scalable cloud infrastructure and storage solutions.'),
('Cybersecurity Solutions', 'Protect your business from cyber threats.'),
('Managed IT Support', '24/7 monitoring and technical support.'),
('Networking & Infrastructure', 'Design and implement secure network systems.');

-- ---------------------------
-- Products Table
-- ---------------------------
DROP TABLE IF EXISTS products;
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (name, description, price) VALUES
('Business Laptop', 'High-performance laptop for business users.', 1200.00),
('Firewall Appliance', 'Hardware firewall for network security.', 3500.00),
('Cloud Backup Plan', 'Subscription for secure offsite backups.', 25.00);

-- ---------------------------
-- Activities Table
-- ---------------------------
DROP TABLE IF EXISTS activities;
CREATE TABLE activities (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  folder VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO activities (name, description, folder) VALUES
('Annual Tech Conference', 'Our participation in global IT conferences.', 'conference'),
('CSR Activities', 'Company social responsibility programs.', 'csr'),
('Team Building', 'Workshops and fun activities for our staff.', 'team');

-- ---------------------------
-- Vacancies Table
-- ---------------------------
DROP TABLE IF EXISTS vacancies;
CREATE TABLE vacancies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  location VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO vacancies (title, description, location) VALUES
('IT Support Specialist', 'Provide technical support to clients and resolve IT issues.', 'New York, USA'),
('Cloud Engineer', 'Design, implement, and maintain cloud infrastructure.', 'London, UK'),
('Cybersecurity Analyst', 'Monitor and protect company systems from cyber threats.', 'Berlin, Germany');
