<?php
    session_start();
    if (array_key_exists('user', $_SESSION)) {
        header('Location: ../user?user=' . urlencode($_SESSION['user']));
        exit;
    }
    header('Location: ../mainpage');
    exit;
?>