<?php
$erreur = "";

if (isset($_POST['Valider'])) {

    $champs_requis = ['numero', 'client', 'telephone', 'description', 'statut'];
    $champs_manquants = [];
    foreach ($champs_requis as $champ) {
        if (!isset($_POST[$champ]) || trim($_POST[$champ]) === '') {
            $champs_manquants[] = $champ;
        }
    }

    if (!empty($champs_manquants)) {
        $erreur = "Champs manquants : " . implode(', ', $champs_manquants);
    } else {
        $numero = $_POST["numero"];
        $client = $_POST["client"];
        $telephone = $_POST["telephone"];
        $description = $_POST["description"];
        $statut = $_POST["statut"];

        $colis = [
            "numero" => $numero,
            "Client" => $client,
            "telephone" => $telephone,
            "description" => $description,
            "statut" => $statut
        ];

        $fichier = @file_get_contents("colis.json");
        if ($fichier === false) {
            $erreur = "Impossible de lire le fichier colis.json";
        } else {
            $tableau = json_decode($fichier, true);
            if ($tableau === null && json_last_error() !== JSON_ERROR_NONE) {
                $erreur = "Erreur de lecture JSON : " . json_last_error_msg();
            } else {
                if (!is_array($tableau)) {
                    $tableau = [];
                }
                $tableau[] = $colis;

                $json = json_encode($tableau, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                if ($json === false) {
                    $erreur = "Erreur d'encodage JSON : " . json_last_error_msg();
                } else {
                    $resultat = @file_put_contents("colis.json", $json);
                    if ($resultat === false) {
                        $erreur = "Impossible d'écrire dans le fichier colis.json";
                    } else {
                        header("Location: index.php");
                        exit;
                    }
                }
            }
        }
    }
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
    <?php if ($erreur !== ""): ?>
        <p style="color: red; font-weight: bold;"><?php echo htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>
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