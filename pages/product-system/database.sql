-- Product Information System
-- Database: product_db | Main table: products

CREATE DATABASE IF NOT EXISTS product_db;
USE product_db;

-- Lets you re-import this file to reset the table to the sample data.
DROP TABLE IF EXISTS products;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL
);

-- Fictional sample records
INSERT INTO products (product_name, category, price, stock) VALUES
    ('Notebook', 'School Supplies', 45.50, 20),
    ('Ballpoint Pen (Blue)', 'School Supplies', 8.00, 150),
    ('Scientific Calculator', 'Electronics', 425.75, 0);
