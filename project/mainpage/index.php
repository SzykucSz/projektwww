<?php
    include "../db.php";
    session_start();
    if (array_key_exists('action', $_GET) && $_GET['action'] === 'out') {
        unset($_SESSION['user']);
        unset($_SESSION['mod']);
        $logged = false;
    } else {
        $logged = array_key_exists('user', $_SESSION);
    }
?>
<!DOCTYPE html> 
<html lang="pl"> 
    <head>
        <meta charset="UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
        <title>Strona Główna</title> 
        <link rel = "stylesheet" href = "../css.css">
    </head> 
    <body class = class1> <!--echo-->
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
            <h1>Witaj w Bazie gier komputerowych</h1>
        </div>
        <div id ="ostatnie" style="display: flex; flex-direction: row;">
            <div style="width: 1vw;"></div>
            <div class ="recent">
                <h4>Ostatnio dodane:</h4>
                <table style="width: 25vw;"> <!--echo-->
                    <tbody>
                        <?php 
                            $games =  $pdo ->query("SELECT title FROM entries ORDER BY `date` DESC LIMIT 5") ->fetchAll(PDO::FETCH_COLUMN);
                            foreach($games as $game) {
                                echo "<tr><td class ='click' onclick =".'"document.location='."'../entry?game=".urlencode($game)."'".'">';
                                echo htmlspecialchars($game);
                                echo "</td></tr>";
                            }
                        ?>
                    </tbody>
                </table>
            </div>
            <div style="width: 4vw;"></div>
            <div class ="recent">
                <h4>Ostatnie oceny:</h4>
                <table style="width: 40vw; table-layout: fixed; border-collapse: collapse;"> <!--echo-->
                    <tbody>
                        <?php
                            $games =  $pdo ->query("SELECT * FROM scores ORDER BY `date` DESC LIMIT 5") ->fetchAll(PDO::FETCH_ASSOC);
                            foreach($games as $game) {
                                echo "<tr><td class ='click' onclick =".'"document.location='."'../entry?game=".urlencode($game['game'])."'".'">';
                                echo htmlspecialchars($game['game']);
                                echo "</td><td>";
                                echo $game['score'];
                                echo "</td></tr>";
                            }
                        ?>
                    </tbody>
                </table>
            </div>
            <div style="width: 4vw;"></div>
            <div class ="recent">
                <h4>Nowi Użytkownicy:</h4>
                <table style="width: 25vw;"> <!--echo-->
                    <tbody>
                        <?php 
                            $users =  $pdo ->query("SELECT username FROM users ORDER BY `date` DESC LIMIT 5") ->fetchAll(PDO::FETCH_COLUMN);
                            foreach($users as $user) {
                                echo "<tr><td class ='click' onclick =".'"document.location='."'../user?user=".urlencode($user)."'".'">';
                                echo htmlspecialchars($user);
                                echo "</td></tr>";
                            }
                        ?>
                    </tbody>
                </table>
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