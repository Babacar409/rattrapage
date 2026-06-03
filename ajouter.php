<?php
require_once __DIR__ . '/includes/data.php';

if (isset($_POST['Valider'])) {
    $colis = [
        "numero" => $_POST['numero'],
        "Client" => $_POST['client'],
        "telephone" => $_POST['telephone'],
        "description" => $_POST['description'],
        "statut" => $_POST['statut']
    ];

    $tableau = loadColis();
    $tableau[] = $colis;
    saveColis($tableau);

    header("location:index.php");
    exit;
}

$pageTitle = "Ajouter colis";
require_once __DIR__ . '/includes/header.php';
?>

<h1>Ajouter colis</h1>
<form method="post">
    <input type="text" name="numero" placeholder="numero de suivi" required>
    <input type="text" name="client" placeholder="Nom du client" required>
    <input type="text" name="telephone" placeholder="telephone" required>
    <input type="text" name="description" placeholder="description" required>
    <select name="statut">
        <option>EN ATTENTE</option>
        <option>EN COURS</option>
        <option>LIVRE</option>
    </select>
    <button type="submit" name="Valider">Ajouter</button>
</form>
<a href="index.php">Voir les Colis</a>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
