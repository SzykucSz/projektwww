<?php 
    $pdo = new PDO( 
    "mysql:host=localhost; dbname=games; charset=utf8mb4", "root", ""); 
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    function safe_filename($title) {
        return str_replace([':', '/', '\\', '?', '*'], '-', $title);
    }
?> 