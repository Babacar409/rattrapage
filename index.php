<?php
$fichier = file_get_contents("colis.json");
$colis = json_decode($fichier, true);

$recherche = "";
if (isset($_GET["recherche"])){
    $recherche = $_GET["recherche"];
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Liste des colis</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1> Liste des colis </title>
<a href = "ajouter.php">
    <button> Ajouter un colis</button>
</a>
<br><br>
