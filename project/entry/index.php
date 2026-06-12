<?php
    session_start();
    include '../db.php';
    if (array_key_exists('game', $_GET)) {
        $a = $pdo -> prepare('SELECT * FROM entries WHERE title = ?');
        $a -> execute([$_GET['game']]);
        $game = $a ->fetch(PDO::FETCH_ASSOC);
        if (!$game) {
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
                    if (!(array_key_exists('mod', $_SESSION) && $_SESSION['mod'] === 1)) {
                        echo 'hidden ';
                    } else {
                        echo "onclick =" . '"document.location=' . "'delete.php?name=" . urlencode($game['title']) . "'" . '" ';
                    }
                ?>>usuń</button>
            </nav>
        </div>
        <p id="contributor">Wstawione przez: <?php echo htmlspecialchars($game['contributor']);?></p>
        <div style="display: flex; flex-direction: row;">
            <div>
                <div id ="tytul">
                    <h1><?php echo htmlspecialchars($game['title']);?></h1>
                </div>
                <img src ="../assets/<?php echo safe_filename($game['title']);?>.webp">
                <h3>Ocena:</h3>
                <h1>
                    <?php
                        $a = $pdo -> prepare('SELECT score FROM scores WHERE game = ?');
                        $a -> execute([$game['title']]);
                        $scores = $a -> fetchAll(PDO::FETCH_COLUMN);
                        if ($scores) {
                            $numberOf = 0;
                            $sum = 0;
                            foreach ($scores as $score) {
                                $numberOf = $numberOf + 1;
                                $sum = $sum + $score;
                            }
                            $sum = $sum/$numberOf;
                            echo number_format($sum,2,'.','');
                        } else {
                            echo '-';
                            $numberOf = 0;
                            $sum = 0;
                        }
                    ?>
                </h1>
            </div>
            <div style = "width: 4vw;"></div>
            <div>
                <div  <?php
                    if (!array_key_exists('user', $_SESSION)){echo 'hidden ';}
                ?>>
                    <h2>Oceń</h2>
                    <span id = 'score'></span>
                </div>
                <div style = "width: 60vw" id = "opis"> 
                    <h2>Opis</h2>
                    <p><?php
                        $content = file_get_contents('../descriptions/' . safe_filename($game['title']) . ".txt");
                        echo htmlspecialchars($content);
                    ?></p> <!--echo-->
                </div>
                <div <?php if ($numberOf === 0) {echo 'hidden';}?> >
                    <div><h2>Wykres</h2></div>
                    <div style = "width: 50vw;" id = "wykres">
                        <?php
                            if ($numberOf != 0) {
                                for ($i = 1; $i != 11; $i++) {
                                    $a = $pdo -> prepare('SELECT COUNT(*) FROM scores WHERE score = ? AND game = ?');
                                    $a -> execute([$i, $game['title']]);
                                    $sum = ($a ->fetch(PDO::FETCH_COLUMN))/$numberOf*49;
                                    echo '<div style="height: 0.5vw; color: crimson;">' . $i . '</div><div class = "slup" style="height: 2.5vw; width: ' . number_format($sum,2,'.','') . 'vw;"></div><div style="height: 0.5vw;"></div>';
                                }
                            }
                        ?>
                    </div>
                    <div style ='height: 2vw;'></div>
                </div>
            </div>
        </div>
        <script>
            <?php if (!$logged) {echo '/*';}?>
            let currentScore = <?php
                if ($logged) {
                    $a = $pdo -> prepare('SELECT score FROM scores WHERE game = ? AND user = ?');
                    $a -> execute([$game['title'], $_SESSION['user']]);
                    $score = $a ->fetch(PDO::FETCH_COLUMN);
                    if ($score) {
                        echo $score;
                    } else {
                        echo '0';
                    }
                }
            ?>;
            let a = document.getElementById('score');
            let star;
            for (let i = 1; i != 11; i++) {
                star = document.createElement('span');
                star.innerHTML = '*';
                star.className = 'click';
                star.style.fontSize = '4vw';
                if (currentScore >= i) {
                    star.style.color = 'black';
                } else {
                    star.style.color = 'blue';
                }
                star.onclick = () => add_score(i);
                a.appendChild(star);
            }
            <?php if (!$logged) {echo '*/';}?>
        </script>
    </body>
    <footer>
        <h3>Stworzone przez:</h3>
        <p>Szymon Szykuć</p>
        <p>Paweł Łazarecki</p>
    </footer>
</html>