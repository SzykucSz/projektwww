<?php
    session_start();
    include '../db.php';
    if (array_key_exists('login', $_POST) && array_key_exists('password', $_POST) && array_key_exists('repeat', $_POST) && is_string($_POST['login']) && is_string($_POST['password']) && is_string($_POST['repeat'])) {
        $login = $_POST['login'];
        $password = $_POST['password'];
        $repeat = $_POST['repeat'];
        if ($password !== $repeat) {
            $_SESSION['alert'] = 1;
            header('Location: ../register');
            exit;
        }
        $a = $pdo -> prepare('SELECT * FROM users WHERE username = ?');
        $a -> execute([$login]);
        $res = $a -> fetch(PDO::FETCH_ASSOC);
        if ($res) {
            $_SESSION['alert'] = 2;
            header('Location: ../register');
            exit;
        }
        $password = password_hash($password, PASSWORD_DEFAULT);
        $a = $pdo -> prepare('INSERT INTO users (username, password, date, moderator) VALUES (?, ?, NOW(), ?)');
        $a -> execute([$login, $password, 0]);
        $_SESSION['user'] = $login;
        header('Location: ../mainpage');
        exit;
    }
    $_SESSION['alert'] = 1;
    header('Location: ../register');
    exit;
?>