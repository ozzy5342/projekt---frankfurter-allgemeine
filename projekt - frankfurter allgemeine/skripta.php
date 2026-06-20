<?php
include 'connect.php';

$date = date("d. m. Y.");
$title = $_POST['title'];
$description = $_POST['description'];
$text = $_POST['text'];
$image = $_FILES['image']['name'];
$category = $_POST['category'];
if(isset($_POST['isArticleShown'])){
 $isArticleShown=1;
}else{
 $isArticleShown=0;
}

$targetDir = "slike/";
$targetFile = $targetDir . basename($image);

move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);

$query = "INSERT INTO vijest (articleDate, articleTitle, articleSubtitle, 
articleText, articleImage, articleCategory, isArticleShown) 
VALUES ('$date', '$title', '$description', '$text', 
'$image', '$category', '$isArticleShown')";

$result = mysqli_query($dbc, $query) or die('Error querying databese.');

mysqli_close($dbc);

header("Location: indeks.php");
exit;
?>