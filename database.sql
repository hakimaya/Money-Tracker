CREATE DATABASE IF NOT EXISTS money_tracker;

USE money_tracker;


CREATE TABLE IF NOT EXISTS users(
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP 
);

CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(65) NOT NULL,
    description TEXT,
    user_id INT NOT NULL,
    FOREIGN KEY(user_id) REFERENCES users(id),
    UNIQUE(name,user_id),
    UNIQUE(id,user_id)
);

CREATE TABLE IF NOT EXISTS transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    FOREIGN KEY(user_id) REFERENCES users(id),
    amount DECIMAL(8,2) NOT NULL CHECK (amount > 0),
    description TEXT NOT NULL,
    type ENUM('expense', 'income') NOT NULL,
    transaction_date DATE NOT NULL,
    category_id INT NOT NULL,
    FOREIGN KEY (category_id,user_id) REFERENCES categories(id,user_id)
);



SHOW TABLES;

DESCRIBE users;
DESCRIBE categories;
DESCRIBE transactions;