<?php
    include "../db.php";
    session_start();
    $logged = array_key_exists('user', $_SESSION);
    if (!array_key_exists('page', $_GET) || !is_numeric($_GET['page'])) {
        $page = 1;
    } else {
        $page = intval($_GET['page']);
    }
    $a = $pdo -> prepare('SELECT COUNT(*) FROM entries WHERE title LIKE ?');
    if (array_key_exists('query', $_GET)){
        $q = $_GET['query'];
    } else {
        header('Location: ../gamelist');
        exit;
    }
    $a->execute([$q . '%']);
    $max = $a -> fetchColumn();
    $max = (int) ceil($max/10);
    if ($max === 0) {
        $max = 1;
    }
    if ($max < $page) {
        $page = $max;
    }
?>
<!DOCTYPE html> 
<html lang="pl"> 
    <head>
        <meta charset="UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
        <title>Wyniki Wyszukiwania</title> 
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
            <h1>Wyniki wyszukiwania</h1>
        </div>
        <div id="wyniki-wyszukiwania" style="display: flex; flex-direction: row;">
            <div style="width: 1vw;"></div>
            <div class="recent">
                <h4>Znalezione gry dla frazy: "<?php echo htmlspecialchars($q); ?>"</h4> <!--echo-->
                <table style="width: 60vw; table-layout: fixed; border-collapse: collapse;"> <thead>
                        <tr style="text-align: left;">
                            <th style="width: 45vw; padding-bottom: 10px;">Tytuł gry</th>
                        </tr>
                    </thead>
                    <tbody> <!--echo-->
                        <?php
                            if (array_key_exists('query', $_GET)){
                                $q = $_GET['query'];
                                $a = $pdo -> prepare("SELECT title FROM entries WHERE title LIKE ? ORDER BY title ASC LIMIT 10 OFFSET " .($page*10-10));
                                $a->execute([$q . '%']);
                                $games = $a->fetchAll(PDO::FETCH_COLUMN);
                                foreach($games as $game) {
                                    echo "<tr><td class ='click' onclick =".'"document.location='."'../entry?game=".urlencode($game)."'".'">';
                                    echo htmlspecialchars($game);
                                    echo "</td></tr>";
                                }
                            } else {
                                $q = "   ";
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div>
            <button <?php if ($page === 1) {echo 'hidden';}?> onclick="document.location='?page=<?php echo ($page - 1);?>&query=<?php echo urlencode($q);?>'">
                Poprzednia
            </button>
            <button <?php if  ($page === $max) {echo 'hidden';}?> onclick="document.location='?page=<?php echo ($page + 1);?>&query=<?php echo urlencode($q);?>'">
                Następna
            </button>
        </div>
    </body>
    <footer>
        <h3>Stworzone przez:</h3>
        <p>Szymon Szykuć</p>
        <p>Paweł Łazarecki</p>
    </footer>
</html>