-- Restaurant Website Database Schema

-- Create Database
CREATE DATABASE IF NOT EXISTS restaurant_db;
USE restaurant_db;

-- Menu Items Table
CREATE TABLE IF NOT EXISTS menu_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT,
    price DECIMAL(8, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Reservations Table
CREATE TABLE IF NOT EXISTS reservations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    date DATE NOT NULL,
    time TIME NOT NULL,
    guests INT NOT NULL,
    special_requests TEXT,
    status VARCHAR(20) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contact Messages Table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    seen BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample Menu Items
INSERT INTO menu_items (name, category, description, price) VALUES
('Bruschetta', 'Appetizers', 'Crispy bread with tomatoes, garlic, and basil', 8.99),
('Calamari Fritti', 'Appetizers', 'Fried squid rings with lemon and marinara sauce', 10.99),
('Grilled Salmon', 'Main Course', 'Fresh salmon fillet with seasonal vegetables', 24.99),
('Spaghetti Carbonara', 'Main Course', 'Classic Italian pasta with bacon, eggs, and parmesan', 16.99),
('Ribeye Steak', 'Main Course', 'Prime cut steak with garlic butter and potatoes', 32.99),
('Tiramisu', 'Desserts', 'Traditional Italian dessert with mascarpone and coffee', 7.99),
('Panna Cotta', 'Desserts', 'Smooth vanilla flavored cream dessert', 6.99),
('House Wine Red', 'Wine', 'Premium red wine selection', 45.00),
('House Wine White', 'Wine', 'Premium white wine selection', 42.00),
('Homemade Iced Tea', 'Beverages', 'Refreshing iced tea with fresh lemon', 3.99);

-- Indexes for better performance
CREATE INDEX idx_menu_category ON menu_items(category);
CREATE INDEX idx_reservations_date ON reservations(date);
CREATE INDEX idx_reservations_email ON reservations(email);
CREATE INDEX idx_contact_seen ON contact_messages(seen);
