<?php
    include '../db.php';
    if (array_key_exists('q', $_REQUEST) && is_string($_REQUEST['q']) && $_REQUEST['q'] !== "") {
        $q = $_REQUEST['q'];
        $a = $pdo -> prepare("SELECT title FROM entries WHERE title LIKE ? LIMIT 4");
        $a->execute([$q . '%']);
        $games = $a ->fetchAll(PDO::FETCH_COLUMN);
        foreach($games as $game) {
            echo "<tr><td class='click' onclick =".'"document.location='."'../entry?game=".urlencode($game)."'".'">';
            echo htmlspecialchars($game);
            echo "</td></tr>";
        }
    }
?>
