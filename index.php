<?php
$colis = [];
$erreur = "";

$fichier = @file_get_contents("colis.json");
if ($fichier === false) {
    $erreur = "Impossible de lire le fichier colis.json";
} else {
    $colis = json_decode($fichier, true);
    if ($colis === null && json_last_error() !== JSON_ERROR_NONE) {
        $erreur = "Erreur de lecture JSON : " . json_last_error_msg();
        $colis = [];
    }
}

$recherche = "";
if (isset($_GET["recherche"])){
    $recherche = htmlspecialchars($_GET["recherche"], ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Liste des colis</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1> Liste des colis </h1>
<?php if ($erreur !== ""): ?>
    <p style="color: red; font-weight: bold;"><?php echo htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>
<a href = "ajouter.php">
    <button> Ajouter un colis</button>
</a>
<br><br>
