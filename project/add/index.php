<?php
    include "../db.php";
    session_start();
    $logged = array_key_exists('user', $_SESSION);
    if (!$logged) {
        header('Location: ../login');
        unset($_SESSION['alert']);
        exit;
    }
?>
<!DOCTYPE html> 
<html lang="pl"> 
    <head>
        <meta charset="UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
        <title>Dodaj</title> 
        <link rel="stylesheet" href="../css.css">
        <style>
            form {
                display: grid;
                place-items: center;
            }
        </style>
    </head>
    <script>
        <?php
            if (array_key_exists('alert', $_SESSION)) {
                echo 'alert("' . $_SESSION['alert'] . '");';
                unset($_SESSION['alert']);
            }
            
        ?>
    </script>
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
            <h1>Zaproponuj nową grę</h1>
        </div>
        <div id="dodaj-zawartosc" style="display: flex; flex-direction: row;">
            <div style="width: 1vw;"></div>
            <div class="recent" style="width: 50vw; padding: 20px;">
                <br>
                <form action="adding.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="title">Tytuł gry:</label><br>
                        <input type="text" id="title" name="title" required placeholder="Tytuł">
                    </div>
                    <div class="form-group">
                        <label for="game_image">Grafika / Okładka (1 plik):</label><br>
                        <input type="file" id="game_image" name="game_image" accept="image/webp">
                    </div>
                    <div class="form-group">
                        <label for="description">Opis:</label><br>
                        <textarea id="description" name="description" rows="5" placeholder="Napisz kilka słów o tej grze..."></textarea>
                    </div>
                    <br>
                    <button type="submit" class="btn-submit">Dodaj</button>
                </form>
            </div>
            <div style="width: 1vw;"></div>
        </div>
    </body>
    <footer>
        <h3>Stworzone przez:</h3>
        <p>Szymon Szykuć</p>
        <p>Paweł Łazarecki</p>
    </footer>
</html>