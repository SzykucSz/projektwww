<?php
    include "../db.php";
    session_start();
    $logged = array_key_exists('user', $_SESSION);
?>
<!DOCTYPE html> 
<html lang="pl"> 
    <head>
        <meta charset="UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
        <title>Logowanie</title>
        <link rel = "stylesheet" href = "../css.css">
        <style>
            form {
                display: grid;
                place-items: center;
            }
            #rejestr {
                display: grid;
                place-items: center;
            }
        </style>
    </head> 
    <body class = 'class1'> <!--echo-->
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
        <div id ="tytul">
            <h1>O Nas</h1>
        </div>
        <div style="display: flex; flex-direction: row;">
            <div style="width: 1vw;"></div>
            <div class ="recent" style="width: 70vw; padding-right: 2vw;">
                <h4>Kim jesteśmy?</h4>
                <p>Jesteśmy studentami pierwszego roku Informatyki na Uniwersytecie w Siedlcach</p><br>
                <h4>O stronie</h4>
                <p>Strona ta ma służyć jako projekt zaliczeniowy z przedmiotu Podstawy technologii www i stanowi prostą stronę do zbierania rekordów na temat gier komputerowych. Strona zgodnie z założeniami predmiotu pozwla na dynamiczne dodawanie tychże rekordów, wyświetlanie ich a także ocenianie.</p><br>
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