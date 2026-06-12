<?php
    session_start();
    include '../db.php';
    if (array_key_exists('mod', $_SESSION) && $_SESSION['mod'] === 1) { 
        if (array_key_exists('name', $_GET)) {
            $a = $pdo -> prepare('DELETE FROM entries WHERE title = ?');
            $a -> execute([$_GET['name']]);
            $a = $pdo -> prepare('DELETE FROM scores WHERE game = ?');
            $a -> execute([$_GET['name']]);
            unlink("../descriptions/" . safe_filename($_GET['title']) . ".txt");
            unlink("../assets/" . safe_filename($_GET['title']) . ".webp");
        }
    }
    header('Location: ../mainpage');
    exit;
?>