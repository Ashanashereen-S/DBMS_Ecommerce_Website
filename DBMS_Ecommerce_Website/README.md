# DBMS E-Commerce Website

A PHP + MySQL mini e-commerce application for academic DBMS demonstration.

## Features
- Product listing from MySQL
- Add items to a session cart
- Checkout and save orders/order items
- Product stock update after checkout
- Admin-style order summary

## Requirements
- XAMPP (Apache + MySQL) or PHP 8+ and MySQL 8+
- PHP PDO MySQL extension enabled

## Setup with XAMPP
1. Copy this folder into `xampp/htdocs/`.
2. Start Apache and MySQL.
3. Import `database/ecommerce.sql` using phpMyAdmin.
4. Edit database settings in `config.php` if needed.
5. Open `http://localhost/03_DBMS_Ecommerce_Website/`.

Demo project only. Add authentication, CSRF protection, validation and payment integration before any real deployment.
