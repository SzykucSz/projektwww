<?php
    include "../db.php";
    session_start();
    $logged = array_key_exists('user', $_SESSION);
    if ($logged) {    
        header('Location: ../mainpage');
        exit;
    }
?>
<?php
    if (array_key_exists('alert', $_SESSION)) {
        $check = false;
        unset($_SESSION['alert']);
    } else {
        $check = true;
    }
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
        <div style="height: 10vw;"></div>
        <div>
            <form style="flex-direction: column;" action="verify.php" method="post" style="display: flex; flex-direction: row;">
                <h1>Zaloguj się</h1>
                <label for="login"><h3>Nazwa Użytkownika</h3></label>
                <input type="text" id="login" name="login" style="width: 20vw;"><div style="width: 1vw;"></div>
                <label for="password"><h3>Hasło</h3></label>
                <input type="password" id="password" name="password" style="width: 20vw;"><div style="width: 1vw;"></div>
                <div style="height: 2vw;"></div>
                <input style="width: 10vw;" type ="submit" value="zaloguj">
            </form>
        </div>
        <a href ="../register" id = 'rejestr'>Dołącz do nas</a>
        <div style="height: 10vw;"></div>
        <script>
            <?php if ($check) {echo '/*';}?>
            alert("Niewłaściwe dane logowania");
            <?php if ($check) {echo '*/';}?>
        </script>
    </body>
    <footer>
        <h3>Stworzone przez:</h3>
        <p>Szymon Szykuć</p>
        <p>Paweł Łazarecki</p>
    </footer>
</html>