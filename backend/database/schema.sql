-- ShopEasy Database Schema

-- Create database
CREATE DATABASE IF NOT EXISTS shopeasy_db;
USE shopeasy_db;

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    original_price DECIMAL(10,2) DEFAULT 0.00,
    image_url TEXT,
    category VARCHAR(100),
    stock INT DEFAULT 0,
    featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    customer_email VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    customer_address TEXT NOT NULL,
    customer_city VARCHAR(100) NOT NULL,
    customer_pincode VARCHAR(10) NOT NULL,
    items_json JSON NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    payment_method ENUM('razorpay', 'cod') NOT NULL,
    status ENUM('pending', 'confirmed', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    razorpay_order_id VARCHAR(255),
    razorpay_payment_id VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample products
INSERT INTO products (name, description, price, original_price, image_url, category, stock, featured) VALUES
('Wireless Bluetooth Headphones', 'Premium quality wireless headphones with noise cancellation and 20-hour battery life.', 2999.00, 4999.00, 'https://images.pexels.com/photos/3394650/pexels-photo-3394650.jpeg?auto=compress&cs=tinysrgb&w=500', 'Electronics', 50, 1),
('Smart Fitness Watch', 'Advanced fitness tracking with heart rate monitor, GPS, and waterproof design.', 8999.00, 12999.00, 'https://images.pexels.com/photos/393047/pexels-photo-393047.jpeg?auto=compress&cs=tinysrgb&w=500', 'Electronics', 30, 1),
('Premium Coffee Beans', 'Freshly roasted premium arabica coffee beans from the best plantations.', 599.00, 799.00, 'https://images.pexels.com/photos/894695/pexels-photo-894695.jpeg?auto=compress&cs=tinysrgb&w=500', 'Food', 100, 0),
('Organic Cotton T-Shirt', '100% organic cotton t-shirt with comfortable fit and eco-friendly materials.', 899.00, 1299.00, 'https://images.pexels.com/photos/1040945/pexels-photo-1040945.jpeg?auto=compress&cs=tinysrgb&w=500', 'Clothing', 75, 0),
('Leather Laptop Bag', 'Genuine leather laptop bag with multiple compartments and professional design.', 3499.00, 4999.00, 'https://images.pexels.com/photos/2905238/pexels-photo-2905238.jpeg?auto=compress&cs=tinysrgb&w=500', 'Accessories', 25, 1),
('Wireless Mouse', 'Ergonomic wireless mouse with precision tracking and long battery life.', 1299.00, 1799.00, 'https://images.pexels.com/photos/2115256/pexels-photo-2115256.jpeg?auto=compress&cs=tinysrgb&w=500', 'Electronics', 60, 0);

-- Create indexes for better performance
CREATE INDEX idx_products_category ON products(category);
CREATE INDEX idx_products_featured ON products(featured);
CREATE INDEX idx_orders_customer_email ON orders(customer_email);
CREATE INDEX idx_orders_status ON orders(status);
CREATE INDEX idx_orders_created_at ON orders(created_at);
CREATE INDEX idx_orders_razorpay_order_id ON orders(razorpay_order_id); 