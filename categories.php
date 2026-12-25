<?php
require_once __DIR__ . '/config/database.php';
session_start();
if(!isset($_SESSION['user_id']))
    {
        header("location: auth/login.php");
        exit;
    }
    $id = $_SESSION['user_id'];
    $stm = $pdo->prepare('SELECT id,name,description FROM categories WHERE user_id = :user_id');
    $stm->execute(['user_id' => $_SESSION['user_id']]);
    $categories = $stm->fetchAll(PDO::FETCH_ASSOC);
?>