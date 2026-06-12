<?php
    include '../db.php';
    session_start();
    if (array_key_exists('score', $_REQUEST) && array_key_exists('game', $_REQUEST) && array_key_exists('user', $_SESSION)) {
        $score = $_REQUEST['score'];
        $game = $_REQUEST['game'];
        $user = $_SESSION['user'];
        if (is_numeric($score) && is_string($game)) {
            $score = intval($score);
            if ($score > 0 && $score < 11) {
                $a = $pdo -> prepare('SELECT * FROM scores WHERE game = ? AND user = ?');
                $a -> execute([$game, $user]);
                $r = $a -> fetch();
                if ($r === false) {
                    $a = $pdo -> prepare('INSERT INTO scores (user, score, game, `date`) VALUES (?, ?, ?, NOW())');
                    $a -> execute([$user, $score, $game]);
                } else {
                    $a = $pdo -> prepare('UPDATE scores SET score = ?, `date` = NOW() WHERE game = ? AND user = ?');
                    $a -> execute([$score, $game, $user]);
                }
            }
        }
    }
?>