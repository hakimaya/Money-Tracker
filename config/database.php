<?php
require_once __DIR__ . '/credentials.php';
$dsn =  'mysql:host=127.0.0.1;port=3306;dbname=money_tracker;charset=utf8mb4';

try
{
    $pdo = new PDO($dsn,$username,$password);
}
catch(PDOException $e){
    exit("connexion echouee");
}