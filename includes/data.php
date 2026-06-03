<?php

define('DATA_FILE', __DIR__ . '/../colis.json');

function loadColis(): array {
    $contenu = file_get_contents(DATA_FILE);
    $colis = json_decode($contenu, true);
    return is_array($colis) ? $colis : [];
}

function saveColis(array $colis): void {
    file_put_contents(DATA_FILE, json_encode($colis, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}
