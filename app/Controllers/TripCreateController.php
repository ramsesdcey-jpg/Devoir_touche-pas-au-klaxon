<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Security;
use App\Models\Agency;
use App\Models\Trip;
use App\Models\User;
use DateTimeImmutable;
use Throwable;

class TripCreateController
{
    /**
     * Affiche le formulaire de création.
     */
    public function show(): void
    {
        $this->requireLogin();

        $agencies = (new Agency())->findAll();

        $user = (new User())->findById(
            (int) $_SESSION['user']['id']
        );

        if ($user === false) {
            http_response_code(403);
            echo 'Compte utilisateur introuvable.';
            return;
        }

        $error = $_SESSION['trip_error'] ?? null;
        $old = $_SESSION['trip_old'] ?? [];

        unset($_SESSION['trip_error'], $_SESSION['trip_old']);

        require dirname(__DIR__)
            . '/Views/trips/create.php';
    }

    /**
     * Valide puis enregistre un nouveau trajet.
     */
    public function store(): void
    {
        $this->requireLogin();

        if (!Security::validCsrf(
            $_POST['csrf_token'] ?? null
        )) {
            http_response_code(403);
            echo 'Formulaire invalide.';
            return;
        }

        $departureId = filter_var(
            $_POST['agence_depart'] ?? null,
            FILTER_VALIDATE_INT
        );

        $arrivalId = filter_var(
            $_POST['agence_arrivee'] ?? null,
            FILTER_VALIDATE_INT
        );

        $total = filter_var(
            $_POST['places_total'] ?? null,
            FILTER_VALIDATE_INT
        );

        $available = filter_var(
            $_POST['places_disponibles'] ?? null,
            FILTER_VALIDATE_INT
        );

        $departure = $this->parseDate(
            $_POST['depart_at'] ?? null
        );

        $arrival = $this->parseDate(
            $_POST['arrivee_at'] ?? null
        );

        $agencyModel = new Agency();

        $valid = $departureId !== false
            && $departureId !== null
            && $arrivalId !== false
            && $arrivalId !== null
            && $departureId !== $arrivalId
            && $total !== false
            && $total !== null
            && $total > 0
            && $available !== false
            && $available !== null
            && $available >= 0
            && $available <= $total
            && $departure !== null
            && $arrival !== null
            && $departure > new DateTimeImmutable()
            && $arrival > $departure;

        if ($valid) {
            $valid = $agencyModel->exists($departureId)
                && $agencyModel->exists($arrivalId);
        }

        if (!$valid) {
            $_SESSION['trip_error'] =
                'Erreur. Vérifiez les agences, les dates et les places.';

            $_SESSION['trip_old'] = array_filter(
                $_POST,
                'is_scalar'
            );

            header('Location: /trajets/nouveau', true, 303);
            exit;
        }

        try {
            (new Trip())->create([
                'agence_depart' => $departureId,
                'agence_arrivee' => $arrivalId,
                'depart_at' => $departure->format('Y-m-d H:i:s'),
                'arrivee_at' => $arrival->format('Y-m-d H:i:s'),
                'places_total' => $total,
                'places_disponibles' => $available,
                'utilisateur' => (int) $_SESSION['user']['id'],
            ]);
        } catch (Throwable $exception) {
            error_log($exception->getMessage());

            $_SESSION['trip_error'] =
                "Impossible d'enregistrer le trajet.";

            header('Location: /trajets/nouveau', true, 303);
            exit;
        }

        $_SESSION['flash_success'] =
            'Trajet créé avec succès !';

        header('Location: /', true, 303);
        exit;
    }

    /**
     * Transforme une date HTML en objet DateTimeImmutable.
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

    /**
     * Réserve l'accès aux utilisateurs connectés.
     */
    private function requireLogin(): void
    {
        if (!Security::isLoggedIn()) {
            header('Location: /connexion', true, 303);
            exit;
        }
    }
}
