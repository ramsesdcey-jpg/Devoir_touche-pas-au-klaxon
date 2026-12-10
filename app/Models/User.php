<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    /**
     * Recherche un employé à partir de son email.
     *
     * @return array<string, mixed>|false
     */
    public function findByEmail(string $email): array|false
    {
        $pdo = Database::connect();

        $sql = "SELECT
                    id_utilisateur,
                    nom,
                    prenom,
                    email,
                    mot_de_passe,
                    role
                FROM utilisateurs
                WHERE email = :email
                LIMIT 1";

        $statement = $pdo->prepare($sql);
        $statement->execute(['email' => $email]);

        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    
    /**
     * Recherche un utilisateur par son identifiant.
     *
     * @return array<string, mixed>|false
     */
    public function findById(int $id): array|false
    {
        $pdo = Database::connect();

        $statement = $pdo->prepare(
            'SELECT
                id_utilisateur,
                nom,
                prenom,
                email,
                telephone,
                role
            FROM utilisateurs
            WHERE id_utilisateur = :id'
        );

        $statement->execute([
            'id' => $id,
        ]);

        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    
    /**
     * Récupère la liste de tous les employés.
     *
     * Les mots de passe ne sont jamais retournés.
     *
     * @return array<int, array<string, mixed>>
     */
    public function findAll(): array
    {
        $pdo = Database::connect();

        $sql = "SELECT
                    id_utilisateur,
                    nom,
                    prenom,
                    email,
                    telephone,
                    role
                FROM utilisateurs
                ORDER BY nom ASC, prenom ASC";

        $statement = $pdo->query($sql);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

}