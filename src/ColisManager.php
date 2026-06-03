<?php

namespace App;

class ColisManager
{
    private string $filePath;

    public function __construct(string $filePath)
    {
        $this->filePath = $filePath;
    }

    /**
     * Load all parcels from the JSON file.
     *
     * @return array<int, array<string, string>>
     */
    public function loadColis(): array
    {
        if (!file_exists($this->filePath)) {
            return [];
        }

        $content = file_get_contents($this->filePath);

        if ($content === false || trim($content) === '') {
            return [];
        }

        $data = json_decode($content, true);

        if (!is_array($data)) {
            return [];
        }

        return $data;
    }

    /**
     * Save parcels to the JSON file.
     *
     * @param array<int, array<string, string>> $colis
     */
    public function saveColis(array $colis): bool
    {
        $json = json_encode($colis, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        if ($json === false) {
            return false;
        }

        $result = file_put_contents($this->filePath, $json);

        return $result !== false;
    }

    /**
     * Build a colis array from form POST data.
     *
     * @param array<string, string> $postData
     * @return array<string, string>
     */
    public static function buildColisFromPost(array $postData): array
    {
        return [
            'numero' => $postData['numero'] ?? '',
            'Client' => $postData['client'] ?? '',
            'telephone' => $postData['telephone'] ?? '',
            'description' => $postData['description'] ?? '',
            'statut' => $postData['statut'] ?? '',
        ];
    }

    /**
     * Validate colis data. Returns an array of error messages (empty = valid).
     *
     * @param array<string, string> $colis
     * @return string[]
     */
    public static function validateColis(array $colis): array
    {
        $errors = [];

        if (empty(trim($colis['numero'] ?? ''))) {
            $errors[] = 'Le numéro de suivi est requis.';
        }

        if (empty(trim($colis['Client'] ?? ''))) {
            $errors[] = 'Le nom du client est requis.';
        }

        if (empty(trim($colis['telephone'] ?? ''))) {
            $errors[] = 'Le numéro de téléphone est requis.';
        }

        $validStatuts = ['EN ATTENTE', 'EN COURS', 'LIVRE'];
        if (!empty($colis['statut']) && !in_array($colis['statut'], $validStatuts, true)) {
            $errors[] = 'Le statut est invalide.';
        }

        return $errors;
    }

    /**
     * Add a colis to the JSON store.
     *
     * @param array<string, string> $colis
     */
    public function addColis(array $colis): bool
    {
        $existing = $this->loadColis();
        $existing[] = $colis;

        return $this->saveColis($existing);
    }

    /**
     * Search/filter parcels by a query string (matches numero, Client, telephone, statut).
     *
     * @param array<int, array<string, string>> $colisList
     * @param string $query
     * @return array<int, array<string, string>>
     */
    public static function searchColis(array $colisList, string $query): array
    {
        if (trim($query) === '') {
            return $colisList;
        }

        $query = mb_strtolower(trim($query));

        return array_values(array_filter($colisList, function (array $colis) use ($query): bool {
            foreach ($colis as $value) {
                if (mb_strpos(mb_strtolower((string)$value), $query) !== false) {
                    return true;
                }
            }
            return false;
        }));
    }

    /**
     * Find a colis by its tracking number.
     *
     * @param array<int, array<string, string>> $colisList
     * @param string $numero
     * @return array<string, string>|null
     */
    public static function findByNumero(array $colisList, string $numero): ?array
    {
        foreach ($colisList as $colis) {
            if (($colis['numero'] ?? '') === $numero) {
                return $colis;
            }
        }
        return null;
    }
}
