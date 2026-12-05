<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Agency
{
    /**
     * Récupère les agences par ordre alphabétique.
     *
     * Utilisée dans les formulaires de trajets.
     *
     * @return array<int, array<string, mixed>>
     */
    public function findAll(): array
    {
        $pdo = Database::connect();

        $statement = $pdo->query(
            'SELECT id_agence, ville
            FROM agences
            ORDER BY ville ASC'
        );

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère les agences dans l'ordre de leurs identifiants.
     *
     * @return array<int, array<string, mixed>>
     */
    public function findAllById(): array
    {
        $pdo = Database::connect();

        $statement = $pdo->query(
            'SELECT id_agence, ville
            FROM agences
            ORDER BY id_agence ASC'
        );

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


    /**
     * Recherche une agence par son identifiant.
     *
     * @return array<string, mixed>|false
     */
    public function findById(int $id): array|false
    {
        $pdo = Database::connect();

        $statement = $pdo->prepare(
            'SELECT id_agence, ville
            FROM agences
            WHERE id_agence = :id'
        );

        $statement->execute(['id' => $id]);

        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Crée une nouvelle agence.
     *
     * @return int Identifiant de l'agence créée.
     */
    public function create(string $ville): int
    {
        $pdo = Database::connect();

        $statement = $pdo->prepare(
            'INSERT INTO agences (ville) VALUES (:ville)'
        );

        $statement->execute(['ville' => $ville]);

        return (int) $pdo->lastInsertId();
    }

    /**
     * Modifie la ville d'une agence existante.
     */
    public function update(int $id, string $ville): bool
    {
        $pdo = Database::connect();

        $statement = $pdo->prepare(
            'UPDATE agences
            SET ville = :ville
            WHERE id_agence = :id'
        );

        return $statement->execute([
            'id' => $id,
            'ville' => $ville,
        ]);
    }

    /**
     * Supprime une agence.
     *
     * @return bool True si une agence a été supprimée.
     */
    public function delete(int $id): bool
    {
        $pdo = Database::connect();

        $statement = $pdo->prepare(
            'DELETE FROM agences
            WHERE id_agence = :id'
        );

        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }
}