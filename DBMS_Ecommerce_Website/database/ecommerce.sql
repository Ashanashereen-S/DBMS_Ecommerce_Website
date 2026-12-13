CREATE DATABASE IF NOT EXISTS ecommerce_db;
USE ecommerce_db;

CREATE TABLE IF NOT EXISTS categories (
 id INT AUTO_INCREMENT PRIMARY KEY,
 category_name VARCHAR(80) NOT NULL UNIQUE
);
CREATE TABLE IF NOT EXISTS products (
 id INT AUTO_INCREMENT PRIMARY KEY,
 category_id INT,
 product_name VARCHAR(150) NOT NULL,
 description TEXT,
 price DECIMAL(10,2) NOT NULL,
 stock INT NOT NULL DEFAULT 0,
 FOREIGN KEY(category_id) REFERENCES categories(id)
);
CREATE TABLE IF NOT EXISTS orders (
 id INT AUTO_INCREMENT PRIMARY KEY,
 customer_name VARCHAR(120) NOT NULL,
 customer_email VARCHAR(160) NOT NULL,
 total_amount DECIMAL(10,2) NOT NULL,
 order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS order_items (
 id INT AUTO_INCREMENT PRIMARY KEY,
 order_id INT NOT NULL,
 product_id INT NOT NULL,
 quantity INT NOT NULL,
 unit_price DECIMAL(10,2) NOT NULL,
 FOREIGN KEY(order_id) REFERENCES orders(id),
 FOREIGN KEY(product_id) REFERENCES products(id)
);
INSERT IGNORE INTO categories(id,category_name) VALUES(1,'Fashion'),(2,'Electronics'),(3,'Books');
INSERT INTO products(category_id,product_name,description,price,stock) VALUES
(1,'Cotton Kurti','Comfortable daily wear',799,20),
(1,'Casual Shirt','Regular fit shirt',599,15),
(2,'Wireless Mouse','USB wireless mouse',499,25),
(3,'Database Systems','Introduction to database concepts',450,10);
