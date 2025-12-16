-- Create database
CREATE DATABASE IF NOT EXISTS supplier_management;
USE supplier_management;

-- Create suppliers table
CREATE TABLE IF NOT EXISTS suppliers (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    contact_person VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT(11) NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

-- Create purchases table
CREATE TABLE IF NOT EXISTS purchases (
    id INT(11) NOT NULL AUTO_INCREMENT,
    supplier_id INT(11) NOT NULL,
    product_name VARCHAR(200) NOT NULL,
    quantity INT(11) NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    purchase_date DATE NOT NULL,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE CASCADE
);

-- Insert sample user (password: admin123)
INSERT INTO users (username, email, password, full_name) VALUES
('admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator');

-- Insert sample data for suppliers
INSERT INTO suppliers (name, contact_person, email, phone, address) VALUES
('ABC Electronics', 'John Smith', 'john@abcelectronics.com', '+1234567890', '123 Tech Street, Silicon Valley, CA'),
('Global Supplies Co.', 'Sarah Johnson', 'sarah@globalsupplies.com', '+0987654321', '456 Business Ave, New York, NY'),
('Premium Materials Ltd.', 'Michael Brown', 'michael@premiummaterials.com', '+1122334455', '789 Industrial Park, Chicago, IL');

-- Insert sample data for purchases
INSERT INTO purchases (supplier_id, product_name, quantity, unit_price, total_amount, purchase_date, status, notes) VALUES
(1, 'Laptop Computers', 10, 850.00, 8500.00, '2024-12-10', 'completed', 'Dell Latitude series'),
(2, 'Office Chairs', 25, 120.00, 3000.00, '2024-12-12', 'pending', 'Ergonomic design'),
(1, 'Wireless Mice', 50, 25.00, 1250.00, '2024-12-14', 'completed', 'Logitech M330'),
(3, 'Printer Paper (Reams)', 100, 5.50, 550.00, '2024-12-15', 'pending', 'A4 size, 80gsm');