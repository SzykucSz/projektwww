<?php
    session_start();
    include '../db.php';
    if (array_key_exists('login', $_POST) && array_key_exists('password', $_POST)) {
        $login = $_POST['login'];
        $password = $_POST['password'];
        if (is_string($login) && is_string($password)) {
            $a = $pdo ->prepare('SELECT * FROM users WHERE username = ?');
            $a->execute([$login]);
            $user = $a ->fetch(PDO::FETCH_ASSOC);
            if (!$user) {
                $_SESSION['alert'] = 1;
                header('Location: ../login');
                exit;
            }
            if (password_verify($password, $user['password'])) {
                $_SESSION['user'] = $login;
                if ($user['moderator'] === 1) {
                    $_SESSION['mod'] = 1;
                }
                header('Location: ../mainpage');
                exit;
            } else {
                $_SESSION['alert'] = 1;
                header('Location: ../login');
                exit;
            }
        } else {
            $_SESSION['alert'] = 1;
            header('Location: ../login');
            exit;
        }
    }
?>