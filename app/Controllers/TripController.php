<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Trip;

class TripController
{
    /**
     * Affiche la liste publique des trajets.
     *
     * @return void
     */
    public function index(): void
    {
        $tripModel = new Trip();

        $trips = $tripModel->getAvailableTrips();

        require dirname(__DIR__)
            . '/Views/trips/index.php';
    }
}