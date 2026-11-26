-- Database schema for ELECTRONS, rebuilt from the queries the PHP pages use.
CREATE DATABASE IF NOT EXISTS ELECTRONS;
USE ELECTRONS;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    is_admin TINYINT(1) NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS products (
    productName VARCHAR(255) PRIMARY KEY,
    category VARCHAR(100),
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    description TEXT
);
