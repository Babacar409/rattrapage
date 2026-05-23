<?php
if(isset($_POST['Valider'])){
    
    $numero = $_POST["numero"];
    $client = $_POST["client"];
    $telephone = $_POST["telephone"];
    $statut = $_POST["statut"];


    $colis = [
        "numero" => $_POST['numero'],
        "Client" => $_POST['client'],
        "telephone" => $_POST['telephone'],
        "description" => $_POST['description'],
        "statut" => $_POST['statut']
    ];
    $tableau[] = $colis;
    $fichier = file_get_contents("colis.json");
    $tableau = json_decode($fichier, true);
    $tableau[] = $colis;
    file_put_contents ("colis.json",json_encode($tableau));
    header("location:index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ajouter colis</title>
    <link rel= "stylesheet" href="style.css">
</head>
<body>
    <h1> Ajouter colis </h1>
    <form method="post">
        <input type="text" name="numero" placeholder="numero de suivi" required>
        <input type="text" name="client" placeholder="Nom du client" required>
        <input type="text" name="telephone" placeholder="telephone" required>
        <input type="text" name="description" placeholder="description" required>
        <select name="statut">

            <option> EN ATTENTE </option>
            <option> EN COURS </option>
            <option> LIVRE </option>
        </select>

        <button type="submit" name="Valider">Ajouter</button>

</form>
<a href="index.php"> Voir les Colis </a>
</body>
</html>