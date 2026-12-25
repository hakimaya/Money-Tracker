<?php
require_once __DIR__ . 'config/database.php';
session_start();
if($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        $id = $_SESSION['user_id'];
    }
?>