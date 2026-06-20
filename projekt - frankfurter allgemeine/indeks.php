<?php
include 'connect.php';
define('UPLPATH', 'slike/');
?>

<!DOCTYPE html>
<html lang="de">
    <head>
        <title>Frankfurter Allegmeine</title>
        <link rel="stylesheet" type="text/css" href="indeks.css">
        <meta charset="UTF-8">
        <meta name="author" content="Ozana Tomljanović">
    </head>
    
    <body>
        <div id="headerAndSections">
            <header>
                <nav id="navBar">
                    <h3 class="currentTab">HOME</h3>
                    
                    <a href="kategorija.php?id=politik"><h3>POLITIK</h3></a>
                    <a href="kategorija.php?id=sport"><h3>SPORT</h3></a>
                    
                    <a href="login.php"><h3>ADMINISTRACIJA</h3></a>
                    <a href="unos.html"><h3>FORMA</h3></a>
                </nav>

                <hr>
                <div class="logo"><img src="slike/FrankfurterAllgemeineLogo.png" alt="Frankfurter Allgemeine"></div>
                <hr>
            </header>

            <section id="politik">
                <div class="aside">
                    <hr>
                    <h3>POLITIK</h3>
                </div>
                <div class="container">
            <?php
                $query = "SELECT * FROM vijest WHERE isArticleShown=1 AND articleCategory='politik'";
                $result = mysqli_query($dbc, $query);
                $i=0;

                while($row = mysqli_fetch_array($result)){
                    echo '<article>
                        <img src="' . UPLPATH . $row['articleImage'] . '" alt="article 1">
                        
                        <a href="clanak.php?id=' . $row['id'] . '">
                        <h3>' . $row['articleTitle'] . '</h3>
                        </a>

                        <p>' . $row['articleSubtitle'] . '</p>
                    </article>';
                    
                    $i++;

                    if ($i % 3 == 0) {
                        echo '</div></section>';

                        if (mysqli_num_rows($result) > $i) {
                            echo '<section>';
                            echo '<div class="aside"></div>';
                            echo '<div class="container">';
                        }
                    }
                }

                if ($i % 3 != 0) {
                    echo '</div></section>';
                }
            ?>

            <section id="sport">
                <div class="aside">
                    <hr>
                    <h3>SPORT</h3>
                </div>
                <div class="container">
            <?php
                $query = "SELECT * FROM vijest WHERE isArticleShown=1 AND articleCategory='sport'";
                $result = mysqli_query($dbc, $query);
                $i=0;

                while($row = mysqli_fetch_array($result)){
                    echo '<article>
                        <img src="' . UPLPATH . $row['articleImage'] . '" alt="article 1">

                        <a href="clanak.php?id=' . $row['id'] . '">
                        <h3>' . $row['articleTitle'] . '</h3>
                        </a>
                        
                        <p>' . $row['articleSubtitle'] . '</p>
                    </article>';
                    
                    $i++;

                    if ($i % 3 == 0) {
                        echo '</div></section>';

                        if (mysqli_num_rows($result) > $i) {
                            echo '<section>';
                            echo '<div class="aside"></div>';
                            echo '<div class="container">';
                        }
                    }
                }

                if ($i % 3 != 0) {
                    echo '</div></section>';
                }
            ?>
            
        </div>

        <footer>
            <img src="slike/FrankfurterAllgemeineLogo.png" alt="Frankfurter Allgemeine">
            <p>Ozana Tomljanović</p>
            <p>otomljano@tvz.hr</p>
            <p>2026.</p>
        </footer>
    </body>
</html>