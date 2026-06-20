<?php
include 'connect.php';
define('UPLPATH', 'slike/');
$id = $_GET['id']; //isto upitno
define('ID', $id);


$query = "SELECT * FROM vijest WHERE isArticleShown=1 AND id='$id'";
$result = mysqli_query($dbc, $query);
$row = mysqli_fetch_array($result);
$kategorija = $row['articleCategory'];
?>

<!DOCTYPE html>
<html lang="de">
    <head>
        <title>Frankfurter Allegmeine</title>
        <link rel="stylesheet" type="text/css" href="clanak.css">
        <meta charset="UTF-8">
        <meta name="author" content="Ozana Tomljanović">
    </head>
    
    <body>
        <div id="headerAndSections">
            <header>
                <nav id="navBar">
                    <a href="indeks.php"><h3>HOME</h3></a>

                    <?php
                        if($kategorija == 'politik'){
                            echo '<a href="kategorija.php?id=politik"><h3 class="currentTab">POLITIK</h3></a>
                                <a href="kategorija.php?id=sport"><h3>SPORT</h3></a>';
                        }
                        else if($kategorija == 'sport'){
                            echo '<a href="kategorija.php?id=politik"><h3>POLITIK</h3></a>
                                <a href="kategorija.php?id=sport"><h3 class="currentTab">SPORT</h3></a>';
                        }
                    
                    ?>
                    <a href="login.php"><h3>ADMINISTRACIJA</h3></a>
                    <a href="unos.html"><h3>FORMA</h3></a>
                </nav>

                <hr>
                <div class="logo"><img src="slike/FrankfurterAllgemeineLogo.png" alt="Frankfurter Allgemeine"></div>
                <hr>
            </header>

            <section>
                <?php
                    echo '<div class="outer">
                            <div class="inner">
                                <h1>' . $row['articleTitle'] . '</h1>
                                <p class="timestamp">AKTUALISIERT AM ' . $row['articleDate'] . '</p>
                            </div>
                        </div>
                        <img src="' . UPLPATH . $row['articleImage']. '" alt="article">';

                    echo '<div class="content">
                            <h2>' . $row['articleSubtitle'] . '</h2>
                        
                            <p class="text">' . $row['articleText'] . '</p>
                        </div>';
                ?>
            </section>
        </div>

        <footer>
            <img src="slike/FrankfurterAllgemeineLogo.png" alt="Frankfurter Allgemeine">
            <p>Ozana Tomljanović</p>
            <p>otomljano@tvz.hr</p>
            <p>2026.</p>
        </footer>
    </body>
</html>