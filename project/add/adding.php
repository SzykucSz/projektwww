<?php
    session_start();
    include '../db.php';
    $logged = array_key_exists('user', $_SESSION);
    if (!($_SERVER['REQUEST_METHOD'] === 'POST')) {
        header('Location: ../login');
        exit;
    }
    if (!$logged) {
        header('Location: ../login');
        exit;
    }
    if (!(array_key_exists('title', $_POST) && array_key_exists('description', $_POST))) {
        header('Location: ../add');
        exit;
    }
    if (!(is_string($_POST['title']) && is_string($_POST['description']))) {
        header('Location: ../add');
        exit;
    }
    if (!(isset($_FILES['game_image']) && $_FILES['game_image']['error'] === UPLOAD_ERR_OK)) {
        header('Location: ../add');
        exit;
    }
    if ($_FILES["game_image"]["size"] > 2000000) {
        $_SESSION['alert'] = "Zbyt duży plik";
        header('Location: ../add');
        exit;
    }
    if ($_FILES["game_image"]["type"] != "image/webp") {
        $_SESSION['alert'] = "Akceptujemy tylko format webp";
        header('Location: ../add');
        exit;
    }
    $a = $pdo -> prepare('SELECT title FROM entries WHERE title = ?');
    $a -> execute([$_POST['title']]);
    $t = $a -> fetch();
    if ($t) {
        $_SESSION['alert'] = "gra o tej nazwie jest już w bazie";
        header('Location: ../add');
        exit;
    }
    $a = $pdo -> prepare('SELECT title FROM waiting WHERE title = ?');
    $a -> execute([$_POST['title']]);
    $t = $a -> fetch();
    if ($t) {
        $_SESSION['alert'] = "gra o tej nazwie czeka na zatwierdzenie";
        header('Location: ../add');
        exit;
    }
    move_uploaded_file($_FILES['game_image']['tmp_name'], '../assets/' . safe_filename($_POST['title']) . ".webp");
    $a = $pdo -> prepare('INSERT INTO waiting (title, contributor, `date`) VALUES (?, ?, NOW())');
    $a -> execute([$_POST['title'], $_SESSION['user']]);
    $file = fopen("../descriptions/" . safe_filename($_POST['title']) . ".txt", "w");
    fwrite($file, $_POST['description']);
    fclose($file);
    header('Location: ../mainpage');
    exit;
?>