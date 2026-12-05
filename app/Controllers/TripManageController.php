<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Security;
use App\Models\Agency;
use App\Models\Trip;
use DateTimeImmutable;
use Throwable;

class TripManageController
{
    /**
     * Vérifie la connexion et les droits sur un trajet.
     *
     * @return array<string, mixed>
     */
    private function authorizedTrip(int $id): array
    {
        if (!Security::isLoggedIn()) {
            header('Location: /connexion', true, 303);
            exit;
        }

        $trip = (new Trip())->findById($id);

        if ($trip === false) {
            http_response_code(404);
            exit('Trajet introuvable.');
        }

        if (
            !Security::isAdmin()
            && (int) $trip['id_utilisateur']
                !== (int) $_SESSION['user']['id']
        ) {
            http_response_code(403);
            exit('Accès interdit.');
        }

        return $trip;
    }

    /**
     * Affiche le formulaire de modification.
     */
    public function edit(int $id): void
    {
        $trip = $this->authorizedTrip($id);
        $agencies = (new Agency())->findAll();

        $error = $_SESSION['trip_error'] ?? null;
        $old = $_SESSION['trip_old'] ?? [];

        unset($_SESSION['trip_error'], $_SESSION['trip_old']);

        require dirname(__DIR__)
            . '/Views/trips/edit.php';
    }

    /**
     * Vérifie les données puis modifie le trajet.
     */
    public function update(int $id): void
    {
        $this->authorizedTrip($id);
        $this->checkCsrf();

        $data = $this->validatedData();

        if ($data === null) {
            $_SESSION['trip_error'] =
                'Vérifie les agences, les dates et les places.';

            $_SESSION['trip_old'] = array_filter(
                $_POST,
                'is_scalar'
            );

            header("Location: /trajets/$id/modifier", true, 303);
            exit;
        }

        try {
            $updated = (new Trip())->update(
                $id,
                $data,
                (int) $_SESSION['user']['id'],
                Security::isAdmin()
            );
        } catch (Throwable $exception) {
            error_log($exception->getMessage());

            $_SESSION['trip_error'] =
                'Impossible de modifier le trajet.';

            header("Location: /trajets/$id/modifier", true, 303);
            exit;
        }
        
            $_SESSION['flash_success'] =
                'Trajet modifié avec succès !';

            
            $destination = Security::isAdmin()
                ? '/admin/trajets'
                : '/';

            header('Location: ' . $destination, true, 303);
            exit;

    }

    /**
     * Supprime un trajet après vérification des droits.
     */
    public function delete(int $id): void
    {
        $this->authorizedTrip($id);
        $this->checkCsrf();

        try {
            $deleted = (new Trip())->delete(
                $id,
                (int) $_SESSION['user']['id'],
                Security::isAdmin()
            );
        } catch (Throwable $exception) {
            error_log($exception->getMessage());

            http_response_code(500);
            echo 'Impossible de supprimer le trajet.';
            return;
        }

            $_SESSION['flash_success'] = $deleted
                ? 'Trajet supprimé avec succès !'
                : 'Aucun trajet supprimé.';

            
            $destination = Security::isAdmin()
                ? '/admin/trajets'
                : '/';

            header('Location: ' . $destination, true, 303);
            exit;
    }

    /**
     * Vérifie la protection CSRF.
     */
    private function checkCsrf(): void
    {
        if (!Security::validCsrf(
            $_POST['csrf_token'] ?? null
        )) {
            http_response_code(403);
            exit('Formulaire invalide.');
        }
    }

    /**
     * Valide les informations du trajet.
     *
     * @return array<string, int|string>|null
     */
    private function validatedData(): ?array
    {
        $departId = filter_var(
            $_POST['agence_depart'] ?? null,
            FILTER_VALIDATE_INT
        );

        $arriveeId = filter_var(
            $_POST['agence_arrivee'] ?? null,
            FILTER_VALIDATE_INT
        );

        $total = filter_var(
            $_POST['places_total'] ?? null,
            FILTER_VALIDATE_INT
        );

        $disponibles = filter_var(
            $_POST['places_disponibles'] ?? null,
            FILTER_VALIDATE_INT
        );

        $depart = $this->parseDate(
            $_POST['depart_at'] ?? null
        );

        $arrivee = $this->parseDate(
            $_POST['arrivee_at'] ?? null
        );

        if (
            !is_int($departId) || $departId <= 0
            || !is_int($arriveeId) || $arriveeId <= 0
            || $departId === $arriveeId
            || !is_int($total) || $total <= 0
            || !is_int($disponibles)
            || $disponibles < 0
            || $disponibles > $total
            || $depart === null
            || $arrivee === null
            || $depart <= new DateTimeImmutable()
            || $arrivee <= $depart
        ) {
            return null;
        }

        $agency = new Agency();

        if (
            !$agency->exists($departId)
            || !$agency->exists($arriveeId)
        ) {
            return null;
        }

        return [
            'agence_depart' => $departId,
            'agence_arrivee' => $arriveeId,
            'depart_at' => $depart->format('Y-m-d H:i:s'),
            'arrivee_at' => $arrivee->format('Y-m-d H:i:s'),
            'places_total' => $total,
            'places_disponibles' => $disponibles,
        ];
    }

    /**
     * Convertit une date HTML au format attendu.
     */
    private function parseDate(mixed $value): ?DateTimeImmutable
    {
        if (!is_string($value)) {
            return null;
        }

        $date = DateTimeImmutable::createFromFormat(
            '!Y-m-d\TH:i',
            $value
        );

        if (
            $date === false
            || $date->format('Y-m-d\TH:i') !== $value
        ) {
            return null;
        }

        return $date;
    }
}
