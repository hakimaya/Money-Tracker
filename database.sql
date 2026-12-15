CREATE DATABASE IF NOT EXISTS money_tracker;
USE money_tracker;
CREATE TABLE categories 
(
    id iNT PRIMARY KEY AUTO_INCREMENT,
    name  VARCHAR(65) NOT NULL UNIQUE,
    description  TEXT 
);

CREATE TABLE transactions
(
    id  INT PRIMARY KEY AUTO_INCREMENT,
    amount  DECIMAL(8,2) NOT NULL CHECK(AMOUNT> 0),
    description TEXT NOT NULL,
    type   ENUM('expense','income') NOT NULL,
    transaction_data DATE NOT NULL ,
    categoryid INT NOT NULL,
    FOREIGN KEY(categoryid) REFERENCES categories(id) 
);
SHOW TABLES;
DESCRIBE transactions;