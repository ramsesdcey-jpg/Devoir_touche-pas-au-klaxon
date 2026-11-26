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
}
