<?php
    include "../db.php";
    session_start();
    $logged = array_key_exists('user', $_SESSION);
    if (array_key_exists('user', $_GET)) {
        $a = $pdo -> prepare('SELECT * FROM users WHERE username = ?');
        $a -> execute([$_GET['user']]);
        $user = $a ->fetch(PDO::FETCH_ASSOC);
        if (!$user) {
            header('Location: ../mainpage');
            exit;
        }
    } else {
        header('Location: ../mainpage');
        exit;
    }
?>
<!DOCTYPE html> 
<html lang="pl"> 
    <head>
        <meta charset="UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
        <title><?php echo htmlspecialchars($_GET['user']); ?></title> 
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
        <div id="konto-zawartosc" style="display: flex; flex-direction: row;">
            <div style="width: 1vw;"></div>
            <div class="recent" style="width: 50vw;">
                <h4 style="font-size: 1.4rem;">Użytkownik: <span style="color: var(--accent-color);"><?php echo htmlspecialchars($_GET['user'])?></span></h4>
                <h4 style="margin-top: 1rem;">Ostatnie oceny:</h4>
                <table style="width: 100%; table-layout: fixed; border-collapse: collapse;"> <thead>
                        <tr style="text-align: left; border-bottom: 2px solid var(--border-color);">
                            <th style="padding: 0.5rem; color: var(--text-muted);">Gra</th>
                            <th style="padding: 0.5rem; text-align: right; color: var(--text-muted);">Ocena</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $a = $pdo -> prepare('SELECT * FROM scores WHERE user = ? ORDER BY `date` DESC LIMIT 5');
                            $a -> execute([$_GET['user']]);
                            $scores = $a -> fetchAll(PDO::FETCH_ASSOC);
                            if ($scores) { 
                                foreach($scores as $score) {
                                    echo "<tr><td><div class = 'click' onclick=" . '"document.location = ' . "'" . "../entry?game=" . urlencode($score['game']) . "'" . '">';
                                    echo htmlspecialchars($score['game']);
                                    echo "</div></td><td style = 'text-align: right;'>";
                                    echo $score['score'];
                                    echo "</td></tr>";
                                }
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