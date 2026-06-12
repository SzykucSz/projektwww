<?php
    session_start();
    include '../db.php';
    if (array_key_exists('game', $_GET)) {
        $a = $pdo -> prepare('SELECT * FROM waiting WHERE title = ?');
        $a -> execute([$_GET['game']]);
        $game = $a ->fetch(PDO::FETCH_ASSOC);
        if (!$game) {
            header('Location: /pending.php');
            exit;
        }
    } else {
        header('Location: pending.php');
        exit;
    }
    if (!(array_key_exists('mod', $_SESSION) && $_SESSION['mod'] === 1)) {
        header('Location: ../login');
        exit;
    }
?>
<!DOCTYPE html> 
<html lang="pl"> 
    <head>
        <meta charset="UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
        <title><?php 
            echo htmlspecialchars($_GET['game']);
        ?></title> <!--echo-->
        <link rel = "stylesheet" href = "../css.css">
        <script src='script.js'></script><!--echo-->
        <script>
            starting('<?php 
                echo htmlspecialchars($_GET['game']);
            ?>'); 
        </script>
    </head> 
    <body class = 'class1'> <!--echo-->
        <div id="menu">
            <?php
                $logged = array_key_exists('user', $_SESSION);
            ?>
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
                <div style="width: 1vw;"></div>
                <button <?php 
                    echo "onclick =" . '"document.location=' . "'pending.php?delete=" . urlencode($game['title']) . "'" . '"';
                ?>>usuń</button>
                <button <?php 
                    echo "onclick =" . '"document.location=' . "'pending.php?add=" . urlencode($game['title']) . "'" . '"';
                ?>>dodaj</button>
            </nav>
        </div>
        <p id="contributor">Wstawione przez: <?php echo htmlspecialchars($game['contributor']);?></p>
        <div style="display: flex; flex-direction: row;">
            <div>
                <div id ="tytul">
                    <h1><?php echo htmlspecialchars($game['title']);?></h1>
                </div>
                <img src ="../assets/<?php echo safe_filename($game['title']);?>.webp">
            </div>
            <div style = "width: 4vw;"></div>
            <div>
                <div style = "width: 60vw" id = "opis"> 
                    <h2>Opis</h2>
                    <p><?php
                        $content = file_get_contents('../descriptions/' . safe_filename($game['title']) . ".txt");
                        echo htmlspecialchars($content);
                    ?></p> <!--echo-->
                </div>
            </div>
        </div>
    </body>
    <footer>
        <h3>Stworzone przez:</h3>
        <p>Szymon Szykuć</p>
        <p>Paweł Łazarecki</p>
    </footer>
</html>