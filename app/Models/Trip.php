<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Trip
{
    /**
     * Récupère les trajets futurs ayant des places.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAvailableTrips(): array
    {
        $pdo = Database::connect();

        $sql = "
            SELECT
                t.id_trajet,
                t.id_utilisateur,
                d.ville AS ville_depart,
                a.ville AS ville_arrivee,
                t.depart_at,
                t.arrivee_at,
                t.places_disponibles
            FROM trajets AS t
            INNER JOIN agences AS d
                ON t.id_agence_depart = d.id_agence
            INNER JOIN agences AS a
                ON t.id_agence_arrivee = a.id_agence
            WHERE t.places_disponibles > 0
                AND t.depart_at > NOW()
            ORDER BY t.depart_at ASC
        ";

        $statement = $pdo->query($sql);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Enregistre un nouveau trajet en base de données.
     *
     * @param array<string, int|string> $data
     * @return int Identifiant du trajet créé.
     */
    public function create(array $data): int
    {
        $pdo = Database::connect();

        $sql = "INSERT INTO trajets (
                    id_agence_depart,
                    id_agence_arrivee,
                    depart_at,
                    arrivee_at,
                    places_total,
                    places_disponibles,
                    id_utilisateur
                ) VALUES (
                    :agence_depart,
                    :agence_arrivee,
                    :depart_at,
                    :arrivee_at,
                    :places_total,
                    :places_disponibles,
                    :utilisateur
                )";

        $statement = $pdo->prepare($sql);

        $statement->execute([
            'agence_depart' => $data['agence_depart'],
            'agence_arrivee' => $data['agence_arrivee'],
            'depart_at' => $data['depart_at'],
            'arrivee_at' => $data['arrivee_at'],
            'places_total' => $data['places_total'],
            'places_disponibles' => $data['places_disponibles'],
            'utilisateur' => $data['utilisateur'],
        ]);

        return (int) $pdo->lastInsertId();
    }

    /**
     * Recherche un trajet à partir de son identifiant.
     *
     * @return array<string, mixed>|false
     */
    public function findById(int $id): array|false
    {
        $pdo = Database::connect();

        $statement = $pdo->prepare(
            'SELECT * FROM trajets WHERE id_trajet = :id'
        );

        $statement->execute(['id' => $id]);

        return $statement->fetch(PDO::FETCH_ASSOC);
    }


    /**
     * Met à jour un trajet avec contrôle des permissions.
     *
     * @param array<string, int|string> $data
     * @return bool True si une ligne a été modifiée.
     */
    public function update(
        int $id,
        array $data,
        int $userId,
        bool $isAdmin
    ): bool {
        $pdo = Database::connect();

        $sql = "UPDATE trajets
                SET id_agence_depart = :depart,
                    id_agence_arrivee = :arrivee,
                    depart_at = :depart_at,
                    arrivee_at = :arrivee_at,
                    places_total = :total,
                    places_disponibles = :disponibles
                WHERE id_trajet = :id";

        if (!$isAdmin) {
            $sql .= " AND id_utilisateur = :user_id";
        }

        $statement = $pdo->prepare($sql);

        $params = [
            'depart' => $data['agence_depart'],
            'arrivee' => $data['agence_arrivee'],
            'depart_at' => $data['depart_at'],
            'arrivee_at' => $data['arrivee_at'],
            'total' => $data['places_total'],
            'disponibles' => $data['places_disponibles'],
            'id' => $id,
        ];

        if (!$isAdmin) {
            $params['user_id'] = $userId;
        }

        return $statement->execute($params);
    }

    /**
     * Supprime un trajet avec contrôle des permissions.
     */
    public function delete(
        int $id,
        int $userId,
        bool $isAdmin
    ): bool {
        $pdo = Database::connect();

        $sql = 'DELETE FROM trajets WHERE id_trajet = :id';

        if (!$isAdmin) {
            $sql .= ' AND id_utilisateur = :user_id';
        }

        $statement = $pdo->prepare($sql);

        $params = ['id' => $id];

        if (!$isAdmin) {
            $params['user_id'] = $userId;
        }

        $statement->execute($params);

        return $statement->rowCount() > 0;
    }

    /**
     * Récupère tous les trajets pour l'administration.
     *
     * Inclut les trajets passés et complets.
     *
     * @return array<int, array<string, mixed>>
     */
    public function findAllForAdmin(): array
    {
        $pdo = Database::connect();

        $sql = "
            SELECT
                t.id_trajet,
                t.id_utilisateur,
                t.depart_at,
                t.arrivee_at,
                t.places_total,
                t.places_disponibles,
                d.ville AS ville_depart,
                a.ville AS ville_arrivee,
                u.nom,
                u.prenom
            FROM trajets AS t
            INNER JOIN agences AS d
                ON t.id_agence_depart = d.id_agence
            INNER JOIN agences AS a
                ON t.id_agence_arrivee = a.id_agence
            INNER JOIN utilisateurs AS u
                ON t.id_utilisateur = u.id_utilisateur
            ORDER BY t.depart_at DESC
        ";

        $statement = $pdo->query($sql);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère les détails des trajets disponibles.
     *
     * À utiliser uniquement pour un utilisateur connecté.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAvailableTripDetails(): array
    {
        $pdo = Database::connect();

        $sql = "
            SELECT
                t.id_trajet,
                t.places_total,
                u.nom,
                u.prenom,
                u.telephone,
                u.email
            FROM trajets AS t
            INNER JOIN utilisateurs AS u
                ON t.id_utilisateur = u.id_utilisateur
            WHERE t.places_disponibles > 0
            AND t.depart_at > NOW()
        ";

        $statement = $pdo->query($sql);
        $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

        $details = [];

        foreach ($rows as $row) {
            $details[(int) $row['id_trajet']] = $row;
        }

        return $details;
    }
}
