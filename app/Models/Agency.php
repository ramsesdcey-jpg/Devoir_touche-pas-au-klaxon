<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Agency
{
    /**
     * Récupère toutes les agences par ordre alphabétique.
     *
     * @return array<int, array<string, mixed>>
     */
    public function findAll(): array
    {
        $pdo = Database::connect();

        $sql = "SELECT id_agence, ville
                FROM agences
                ORDER BY ville ASC";

        $statement = $pdo->query($sql);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Vérifie qu'une agence existe.
     */
    public function exists(int $id): bool
    {
        $pdo = Database::connect();

        $statement = $pdo->prepare(
            'SELECT 1 FROM agences WHERE id_agence = :id'
        );

        $statement->execute(['id' => $id]);

        return $statement->fetchColumn() !== false;
    }
}