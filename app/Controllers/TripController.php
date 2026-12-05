<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Trip;
use App\Core\Security;

class TripController
{ 
    /**
     * Affiche la liste des trajets disponibles.
     */
    public function index(): void
    {
        $tripModel = new Trip();

        // Informations publiques
        $trips = $tripModel->getAvailableTrips();

        // Coordonnées réservées aux utilisateurs connectés
        $tripDetails = [];

        if (Security::isLoggedIn()) {
            $tripDetails =
                $tripModel->getAvailableTripDetails();
        }

        require dirname(__DIR__)
            . '/Views/trips/index.php';
    }
}