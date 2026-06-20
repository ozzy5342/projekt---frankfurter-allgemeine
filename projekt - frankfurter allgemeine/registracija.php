<?php
include 'connect.php';

$registriranKorisnik = false;
$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ime = $_POST['name'];
    $prezime = $_POST['surname'];
    $username = $_POST['username'];
    $lozinka = $_POST['password'];
    $hashed_password = password_hash($lozinka, CRYPT_BLOWFISH);
    $razina = 0;

    $sql = "SELECT korisnikUsername FROM korisnik WHERE korisnikUsername = ?";
    $stmt = mysqli_stmt_init($dbc);

    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
    }

    if(mysqli_stmt_num_rows($stmt) > 0){
        $msg='Korisničko ime već postoji!';
    }else{
        $sql = "INSERT INTO korisnik (korisnikName, korisnikSurname, korisnikUsername, korisnikPassword, korisnikLevel)
        VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_stmt_init($dbc);

        if (mysqli_stmt_prepare($stmt, $sql)) {
            mysqli_stmt_bind_param($stmt, 'ssssi', $ime, $prezime, $username, $hashed_password, $razina);
            mysqli_stmt_execute($stmt);
            $registriranKorisnik = true;
        }

        if($registriranKorisnik == true){
            header("Location: login.php");
            exit;
        }
    }
}

mysqli_close($dbc);
    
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
                <form name="registracijaForma" method="POST" action="" enctype="multipart/form-data" class="registrationForma">
                    <span id="porukaName" class="bojaPoruke"></span>
                    <label>Name:</label>
                    <br>
                    <input type="text" name="name" id="name" class="input">

                    <br><br>
                    <span id="porukaSurname" class="bojaPoruke"></span>
                    <label>Surname:</label>
                    <br>
                    <input type="text" name="surname" id="surname" class="input">

                    <br><br>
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
                    <span id="porukaRepPassword" class="bojaPoruke"></span>
                    <label>Repeat password:</label>
                    <br>
                    <input type="password" name="repPassword" id="repPassword" class="input">

                    <br><br>
                    <input type="submit" value="Prijava" id='slanje'>
                </form>
            </section>

            <script type="text/javascript">
                document.getElementById("slanje").onclick = function(event) {

                    var slanjeForme = true;

                    var poljeIme = document.getElementById("name");
                    var ime = document.getElementById("name").value;

                    if (ime.length == 0) {
                        slanjeForme = false;
                        document.getElementById("porukaName").innerHTML="<br>Unesite ime!<br>";
                    } else {
                        poljeIme.style.border="1px solid green";
                        document.getElementById("porukaName").innerHTML="";
                    }

                    var poljePrezime = document.getElementById("surname");
                    var prezime = document.getElementById("surname").value;

                    if (prezime.length == 0) {
                        slanjeForme = false;
                        poljePrezime.style.border="1px dashed red";
                        document.getElementById("porukaSurname").innerHTML="<br>Unesite Prezime!<br>";
                    } else {
                        poljePrezime.style.border="1px solid green";
                        document.getElementById("porukaSurname").innerHTML="";
                    }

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
                    var poljePassRep = document.getElementById("repPassword");
                    var passRep = document.getElementById("repPassword").value;

                    if (pass.length == 0 || passRep.length == 0 || pass != passRep) {
                        slanjeForme = false;
                        poljePass.style.border="1px dashed red";
                        poljePassRep.style.border="1px dashed red";
                        document.getElementById("porukaPassword").innerHTML="<br>Lozinke nisu iste!<br>";
                        document.getElementById("porukaRepPassword").innerHTML="<br>Lozinke nisu iste!<br>";
                    } else {
                        poljePass.style.border="1px solid green";
                        poljePassRep.style.border="1px solid green";
                        document.getElementById("porukaPassword").innerHTML="";
                        document.getElementById("porukaRepPassword").innerHTML="";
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