CREATE DATABASE IF NOT EXISTS inventory_system
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE inventory_system;

DROP TABLE IF EXISTS inventory_logs;
DROP TABLE IF EXISTS activity_logs;
DROP TABLE IF EXISTS reports;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS roles;

CREATE TABLE roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role_id INT NOT NULL,
  status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_users_roles FOREIGN KEY (role_id) REFERENCES roles(id)
);

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  category_id INT NOT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  quantity INT NOT NULL DEFAULT 0,
  min_stock_level INT NOT NULL DEFAULT 5,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_products_categories FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE inventory_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  user_id INT NULL,
  old_quantity INT NOT NULL,
  new_quantity INT NOT NULL,
  quantity_change INT NOT NULL,
  note VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_logs_products FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  CONSTRAINT fk_logs_users FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE activity_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  action VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_activity_users FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  report_type VARCHAR(50) NOT NULL,
  generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_reports_users FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

INSERT INTO roles (id, name) VALUES
(1, 'Admin'),
(2, 'User');

-- Passwords are hashed with PHP password_hash().
-- Admin login: admin@example.com / admin123
-- User login: user@example.com / user123
INSERT INTO users (full_name, email, password, role_id, status) VALUES
('System Administrator', 'admin@example.com', '$2y$10$xwR2AjhgAiF/LYMNJoBF5O7e4ZB98eSFOIvrv81uLOs2pz.vi/mli', 1, 'active'),
('Store Employee', 'user@example.com', '$2y$10$mWFFXvtt2QnK5BcpiTV8KuLKn2Fa0JPc/l8Iw.paid0ELwF6Fz8fm', 2, 'active');

INSERT INTO categories (name, description) VALUES
('Electronics', 'Small electronics and accessories'),
('Office Supplies', 'Paper, pens, folders, and office materials'),
('Groceries', 'Packaged food and daily store items'),
('Cleaning', 'Cleaning tools and chemicals');

INSERT INTO products (name, category_id, price, quantity, min_stock_level) VALUES
('USB-C Cable', 1, 6.50, 30, 8),
('Wireless Mouse', 1, 18.90, 9, 10),
('A4 Copy Paper', 2, 4.25, 42, 12),
('Blue Ballpoint Pens', 2, 0.35, 120, 30),
('Coffee Pack 250g', 3, 3.99, 7, 10),
('Dish Soap', 4, 2.20, 22, 8),
('Notebook A5', 2, 1.80, 16, 10),
('AA Batteries 4-Pack', 1, 5.40, 5, 12);

INSERT INTO inventory_logs (product_id, user_id, old_quantity, new_quantity, quantity_change, note) VALUES
(2, 1, 15, 9, -6, 'Sold several units'),
(5, 2, 12, 7, -5, 'Adjusted after stock count'),
(8, 1, 20, 5, -15, 'Monthly sales update');

INSERT INTO activity_logs (user_id, action) VALUES
(1, 'Created initial product categories'),
(1, 'Added seed products'),
(2, 'Updated coffee stock count'),
(1, 'Reviewed low-stock report');
