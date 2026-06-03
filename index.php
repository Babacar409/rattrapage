<?php
require_once __DIR__ . '/includes/data.php';

$colis = loadColis();

$recherche = "";
if (isset($_GET["recherche"])) {
    $recherche = $_GET["recherche"];
}

$pageTitle = "Liste des colis";
require_once __DIR__ . '/includes/header.php';
?>

<h1>Liste des colis</h1>
<a href="ajouter.php">
    <button>Ajouter un colis</button>
</a>
<br><br>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
