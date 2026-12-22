<?php
require_once __DIR__ . 'credentials.php';
$dsn =  'mysql:host=127.0.0.1;port=3306;dbname=money_tracker;charset=utf8mb4';
$pdo = new PDO($dsn,$username,$password);