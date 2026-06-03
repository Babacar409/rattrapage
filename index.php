<?php
require_once __DIR__ . '/security.php';
send_security_headers();

$fichier = file_get_contents(__DIR__ . '/colis.json');
$colis = json_decode($fichier, true);
if (!is_array($colis)) {
    $colis = [];
}

$recherche = '';
if (isset($_GET['recherche'])) {
    $recherche = sanitize_text($_GET['recherche'], 100);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des colis</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Liste des colis</h1>
<a href="ajouter.php">
    <button>Ajouter un colis</button>
</a>
<br><br>

<form method="get" action="index.php">
    <input type="text" name="recherche" placeholder="Rechercher…"
           value="<?= esc($recherche) ?>" maxlength="100">
    <button type="submit">Rechercher</button>
</form>

<table>
    <tr>
        <th>Numéro</th>
        <th>Client</th>
        <th>Téléphone</th>
        <th>Description</th>
        <th>Statut</th>
    </tr>
    <?php foreach ($colis as $c): ?>
        <?php
        // Simple search filter
        if ($recherche !== '' &&
            stripos(($c['numero'] ?? '') . ($c['Client'] ?? ''), $recherche) === false) {
            continue;
        }
        ?>
        <tr>
            <td><?= esc($c['numero'] ?? '') ?></td>
            <td><?= esc($c['Client'] ?? '') ?></td>
            <td><?= esc($c['telephone'] ?? '') ?></td>
            <td><?= esc($c['description'] ?? '') ?></td>
            <td><?= esc($c['statut'] ?? '') ?></td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
