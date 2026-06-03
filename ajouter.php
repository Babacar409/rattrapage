<?php
require_once __DIR__ . '/security.php';
send_security_headers();

$errors = [];

if (isset($_POST['Valider'])) {
    // ---- CSRF check ----
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        $errors[] = 'Session invalide, veuillez réessayer.';
    }

    // ---- Sanitise ----
    $numero      = sanitize_text($_POST['numero'] ?? '', 50);
    $client      = sanitize_text($_POST['client'] ?? '', 100);
    $telephone   = sanitize_text($_POST['telephone'] ?? '', 20);
    $description = sanitize_text($_POST['description'] ?? '', 500);
    $statut      = trim($_POST['statut'] ?? '');

    // ---- Validate ----
    if ($numero === '') {
        $errors[] = 'Le numéro de suivi est requis.';
    }
    if ($client === '') {
        $errors[] = 'Le nom du client est requis.';
    }
    if (!validate_phone($telephone)) {
        $errors[] = 'Le numéro de téléphone est invalide.';
    }
    if (!validate_statut($statut)) {
        $errors[] = 'Statut invalide.';
    }

    if (empty($errors)) {
        $colis = [
            'numero'      => $numero,
            'Client'      => $client,
            'telephone'   => $telephone,
            'description' => $description,
            'statut'      => $statut,
        ];

        $fichier = file_get_contents(__DIR__ . '/colis.json');
        $tableau = json_decode($fichier, true);
        if (!is_array($tableau)) {
            $tableau = [];
        }
        $tableau[] = $colis;

        file_put_contents(
            __DIR__ . '/colis.json',
            json_encode($tableau, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        );

        header('Location: index.php');
        exit;
    }
}

$csrf = generate_csrf_token();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter colis</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Ajouter colis</h1>

    <?php if (!empty($errors)): ?>
        <div style="color:red;margin-bottom:10px;">
            <ul>
            <?php foreach ($errors as $e): ?>
                <li><?= esc($e) ?></li>
            <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="ajouter.php">
        <input type="hidden" name="csrf_token" value="<?= esc($csrf) ?>">
        <input type="text" name="numero" placeholder="Numéro de suivi" required maxlength="50">
        <input type="text" name="client" placeholder="Nom du client" required maxlength="100">
        <input type="text" name="telephone" placeholder="Téléphone" required maxlength="20">
        <input type="text" name="description" placeholder="Description" required maxlength="500">
        <select name="statut">
            <option>EN ATTENTE</option>
            <option>EN COURS</option>
            <option>LIVRE</option>
        </select>
        <button type="submit" name="Valider">Ajouter</button>
    </form>
    <a href="index.php">Voir les Colis</a>
</body>
</html>
