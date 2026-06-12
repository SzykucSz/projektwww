<?php
    session_start();
    include '../db.php';
    $logged = array_key_exists('user', $_SESSION);
    if (!$logged) {
        header('Location: ../login');
        exit;
    }
    if (!(array_key_exists('mod', $_SESSION) && $_SESSION['mod'] === 1)) {
        header('Location: ../login');
        exit;
    }
    if (array_key_exists('delete', $_GET)) {
        $a = $pdo -> prepare('DELETE FROM waiting WHERE title = ?');
        $a -> execute([$_GET['delete']]);
        unlink("../descriptions/" . safe_filename($_GET['delete']) . ".txt");
        unlink("../assets/" . safe_filename($_GET['delete']) . ".webp");
        header('Location: pending.php');
        exit;
    } else if (array_key_exists('add', $_GET)) {
        $a = $pdo -> prepare('INSERT INTO entries (title, contributor, `date`) VALUES (?, ?, ?)');
        $aa = $pdo -> prepare('SELECT * FROM waiting WHERE title = ?');
        $aa -> execute([$_GET['add']]);
        $e = $aa -> fetch(PDO::FETCH_ASSOC);
        if ($e != false) {
            $a -> execute([$e['title'], $e['contributor'], $e['date'],]);
        }
        $a = $pdo -> prepare('DELETE FROM waiting WHERE title = ?');
        $a -> execute([$_GET['add']]);
        header('Location: pending.php');
        exit;
    }
?>
<!DOCTYPE html> 
<html lang="pl"> 
    <head>
        <meta charset="UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
        <title>Lista do weryfikacji</title> 
        <link rel="stylesheet" href="../css.css">
    </head> 
    <body class="class1">
        <div id="menu">
            <nav style="display: flex; flex-direction: row-reverse;">
                <div style="width: 2vw;"></div>
                <div <?php if ($logged) {echo "hidden";}?> id="logowanie" onclick ="document.location='../login'"> Logowanie </div> <!--echo-->
                <div <?php if (!$logged) {echo "hidden";}?> id="wyloguj" onclick ="document.location='../mainpage?action=out'"> Wyloguj </div> <!--echo-->
                <div <?php if (!$logged) {echo "hidden";}?> style="width: 2vw;"></div> <!--echo-->
                <div <?php if (!$logged) {echo "hidden";}?> id="konto" onclick ="document.location='../account'"> Moje konto </div> <!--echo-->
                <div <?php if (!$logged) {echo "hidden";}?> style="width: 2vw;"></div> <!--echo-->
                <div <?php if (!$logged) {echo "hidden";}?> id ="nazwauzytkownika"><?php if ($logged) {echo htmlspecialchars($_SESSION["user"], ENT_QUOTES);} ?></div> <!--echo-->
            </nav>
            <nav style="display: flex; flex-direction: row;">
                <div class ="navmenuelement" onclick ="document.location='../mainpage'"> Strona Główna </div>
                <div style="width: 1vw;"></div>
                <div class ="navmenuelement" onclick ="document.location='../gamelist'"> Lista Gier </div>
                <div style="width: 1vw;"></div>
                <div class ="navmenuelement" onclick ="document.location='../users'"> Użytkownicy </div>
                <div style="width: 1vw;"></div>
                <div class ="navmenuelement" onclick ="document.location='../search'"> Wyszukaj </div>
                <div style="width: 1vw;"></div>
                <div class ="navmenuelement" onclick ="document.location='../about'"> O Nas </div>
                <div style="width: 1vw;"></div>
                <div class ="navmenuelement" onclick ="document.location='../add'"> Dodaj </div>
            </nav>
        </div>
        <div id="tytul">
            <h1>do weryfikacji</h1>
        </div>
        <div id="lista-zawartosc" style="display: flex; flex-direction: row;">
            <div style="width: 1vw;"></div>
            <div class="recent" style="width: 60vw;">
                <table style="width: 100%; table-layout: fixed; border-collapse: collapse;"> <thead>
                        <tr style="text-align: left;">
                            <th style="width: 45vw; padding-bottom: 10px;">Tytuł</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $games =  $pdo ->query("SELECT * FROM waiting") ->fetchAll(PDO::FETCH_ASSOC);
                            foreach($games as $game) {
                                echo "<tr><td class ='click' onclick =".'"document.location='."'modverification.php?game=".urlencode($game['title'])."'".'">';
                                echo htmlspecialchars($game['title']);
                                echo "</td></tr>";
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </body>
    <footer>
        <h3>Stworzone przez:</h3>
        <p>Szymon Szykuć</p>
        <p>Paweł Łazarecki</p>
    </footer>
</html>