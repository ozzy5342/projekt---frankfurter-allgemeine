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


<?php
session_start();
include 'connect.php';

if(!isset($_SESSION['username']) || $_SESSION['level'] != 1){
    header("Location: login.php");
    exit;
}

define('UPLPATH', 'slike/');
$uspjesnaPrijava = false;
$admin = false;

if(!isset($_SESSION['username']) || $_SESSION['level'] != 1){
    header("Location: login.php");
    exit;
}

// Brisanje i promijena arhiviranosti

if (($uspjesnaPrijava == true && $admin == true) || (isset($_SESSION['username'])) && $_SESSION['level'] == 1) {
    $query = "SELECT * FROM vijest";
    $result = mysqli_query($dbc, $query);

    echo '<section class="editUnos">';
                if(isset($_POST['delete'])){
                    $id=$_POST['id'];
                    $sql = "DELETE FROM vijest WHERE id=? ";
                    $stmt = mysqli_stmt_init($dbc);

                    if(mysqli_stmt_prepare($stmt, $sql)){
                        mysqli_stmt_bind_param($stmt, "i", $id);
                        mysqli_stmt_execute($stmt);
                    }

                    header("Location: administrator.php");
                    exit;
                }

                if(isset($_POST['update'])){
                    $title = $_POST['title'];
                    $description = $_POST['description'];
                    $text = $_POST['text'];
                    $category = $_POST['category'];
                    if(isset($_POST['isArticleShown'])){
                    $isArticleShown=1;
                    }else{
                    $isArticleShown=0;
                    }
                    $id=$_POST['id'];

                    if(!empty($_FILES['image']['name'])){
                        $image = $_FILES['image']['name'];
                        $target_dir = 'slike/' . $image;
                        move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir);

                        $sql = "UPDATE vijest SET articleTitle=?, articleSubtitle=?, articleText=?,
                        articleImage=?, articleCategory=?, isArticleShown=? WHERE id=? ";
                        $stmt = mysqli_stmt_init($dbc);

                        if(mysqli_stmt_prepare($stmt, $sql)){
                            mysqli_stmt_bind_param($stmt, "sssssii", $title, $description, $text, $image, $category, $isArticleShown, $id);
                            mysqli_stmt_execute($stmt);
                        }
                    }
                    else{
                        $sql = "UPDATE vijest SET articleTitle=?, articleSubtitle=?, articleText=?,
                        articleCategory=?, isArticleShown=? WHERE id=? ";
                        $stmt = mysqli_stmt_init($dbc);

                        if(mysqli_stmt_prepare($stmt, $sql)){
                            mysqli_stmt_bind_param($stmt, "ssssii", $title, $description, $text, $category, $isArticleShown, $id);
                            mysqli_stmt_execute($stmt);
                        }
                    }

                    header("Location: administrator.php");
                    exit;
                }

                $query = "SELECT * FROM vijest";
                $result = mysqli_query($dbc, $query);

                while($row = mysqli_fetch_array($result)) {

                    echo '<form name="forma" method="POST" action="" enctype="multipart/form-data" class="editForma">
                        <label>Article title:</label>
                        <br>
                        <input type="text" name="title" class="input" value="' . $row['articleTitle'] . '">

                        <br>
                        <label>Article descirption:</label>
                        <br>
                        <textarea name="description" rows="5" cols="100" class="input">'
                            . $row['articleSubtitle'] .
                        '</textarea>

                        <br>
                        <label>Article text:</label>
                        <br>
                        <textarea name="text" rows="10" cols="100" class="input">'
                            . $row['articleText'] . 
                        '</textarea>

                        <br>
                        <label>Article image:</label>
                        <br>
                        
                        <input type="file" name="image" value="' . $row['articleImage'] . '">
                        <br>
                        <img src="' . UPLPATH . $row['articleImage'] . '" width=100px>

                        <br>
                        <label>Article category:</label>
                        <br>
                        <select name="category" class="input">
                            <option value="politik"' . ($row['articleCategory']=='politik' ? ' selected' : '') . '>POLITIK</option>
                            <option value="sport"' . ($row['articleCategory']=='sport' ? ' selected' : '') . '>SPORT</option>
                        </select>

                        <br>
                        <label>Show article on home page:</label>';

                        if($row['isArticleShown'] == 0) {
                            echo '<input type="checkbox" name="isArticleShown" id="archive"/>';
                        } else {
                            echo '<input type="checkbox" name="isArticleShown" id="archive" checked/>';
                        }
 
                        echo '<input type="hidden" name="id" class="input" value="' . $row['id'] . '">
                        
                        <br>
                        <button type="submit" name="update" value="Prihvati">Izmjeni</button>
                        <button type="submit" name="delete" value="Izbriši">Izbriši</button>
                    </form><hr>';
                }
            echo '</section>';
    
 // Pokaži poruku da je korisnik uspješno prijavljen, ali nije administrator
}
else if ($uspjesnaPrijava == true && $admin == false) {
    echo '<p>Bok ' . $imeKorisnika . '! Uspješno ste prijavljeni, ali niste administrator.</p>';
}
else if (isset($_SESSION['username']) && $_SESSION['level'] == 0) {
    echo '<p>Bok ' . $_SESSION['username'] . '! Uspješno ste prijavljeni, ali niste administrator.</p>';
} 
else if ($uspjesnaPrijava == false) {
    $_SESSION['error'] = "Pogrešno korisničko ime ili lozinka.";
    header("Location: registracija.php");
    exit;
    //<script type="text/javascript">

    //javascript validacija forme

    //</script>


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