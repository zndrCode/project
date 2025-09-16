CREATE DATABASE IF NOT EXISTS crud_app;
USE crud_app;

CREATE TABLE IF NOT EXISTS products (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO products (name, description, price) VALUES 
('Laptop', 'High-performance laptop with 16GB RAM', 999.99),
('Smartphone', 'Latest smartphone with AMOLED display', 699.99),
('Headphones', 'Wireless noise-cancelling headphones', 249.99);