<?php
session_start();
include 'connect.php';
$msg = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Provjera da li korisnik postoji u bazi uz zaštitu od SQL injectiona
    $prijavaImeKorisnika = $_POST['username'];
    $prijavaLozinkaKorisnika = $_POST['password'];
    $sql = "SELECT korisnikUsername, korisnikPassword, korisnikLevel FROM korisnik WHERE korisnikUsername = ?";
    $stmt = mysqli_stmt_init($dbc);

    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, 's', $prijavaImeKorisnika);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
    }

    if(mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $imeKorisnika, $lozinkaKorisnika, $levelKorisnika);
        mysqli_stmt_fetch($stmt);
        
        if (password_verify($prijavaLozinkaKorisnika, $lozinkaKorisnika)) {
            $uspjesnaPrijava = true;

            $_SESSION['username'] = $imeKorisnika;
            $_SESSION['level'] = $levelKorisnika;
        
            if($levelKorisnika == 1) {
                header("Location: administrator.php");
                exit;
            }
            else {
                $msg = "Nemate administratorske ovlasti!";
            }
        } else {
            $msg = "Pogrešna lozinka!";
        }
    }else{
        $msg = "Korisnik ne postoji!";
    }   
}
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
                    <a href="indeks.php"><h3>HOME</h3></a>
                    
                    <a href="kategorija.php?id=politik"><h3>POLITIK</h3></a>
                    <a href="kategorija.php?id=sport"><h3>SPORT</h3></a>
                    
                    <h3 class="currentTab">ADMINISTRACIJA</h3>
                    <a href="unos.html"><h3>FORMA</h3></a>
                </nav>

                <hr>
                <div class="logo"><img src="slike/FrankfurterAllgemeineLogo.png" alt="Frankfurter Allgemeine"></div>
                <hr>
            </header>

            <section class="unos">
                <form name="loginForma" method="POST" action="" enctype="multipart/form-data" class="registrationForma">
                    <label>Username:</label>
                    <?php echo '<span id="porukaUsername" class="bojaPoruke">' . $msg . '</span>'; ?>
                    <br>
                    <input type="text" name="username" id="username" class="input">

                    <br><br>
                    <span id="porukaPassword" class="bojaPoruke"></span>
                    <label>Password:</label>
                    <br>
                    <input type="password" name="password" id="password" class="input">

                    <br><br>
                    <label>Nemate račun? </label>
                    <a href="registracija.php" style="color: blue">Registrirajte se!</a>

                    <br><br>
                    <input type="submit" value="Login" id='slanje'>
                </form>
            </section>

            <script type="text/javascript">
                document.getElementById("slanje").onclick = function(event) {

                    var slanjeForme = true;

                    var poljeUsername = document.getElementById("username");
                    var username = document.getElementById("username").value;

                    if (username.length == 0) {
                        slanjeForme = false;
                        poljeUsername.style.border="1px dashed red";
                        document.getElementById("porukaUsername").innerHTML="<br>Unesite korisničko ime!<br>";
                    } else {
                        poljeUsername.style.border="1px solid green";
                        document.getElementById("porukaUsername").innerHTML="";
                    }

                    var poljePass = document.getElementById("password");
                    var pass = document.getElementById("password").value;

                    if (pass.length == 0) {
                        slanjeForme = false;
                        poljePass.style.border="1px dashed red";
                        document.getElementById("porukaPassword").innerHTML="<br>Lozinke nisu iste!<br>";
                    } else {
                        poljePass.style.border="1px solid green";
                        document.getElementById("porukaPassword").innerHTML="";
                    }

                    if (slanjeForme != true) {
                        event.preventDefault();
                    }
                };

            </script>
        </div>

        <footer>
            <img src="slike/FrankfurterAllgemeineLogo.png" alt="Frankfurter Allgemeine">
            <p>Ozana Tomljanović</p>
            <p>otomljano@tvz.hr</p>
            <p>2026.</p>
        </footer>
    </body>
</html>