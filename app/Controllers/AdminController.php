<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Security;
use App\Models\Agency;
use App\Models\User;
use App\Models\Trip;

class AdminController
{
    /**
     * Vérifie que l'utilisateur possède le rôle admin.
     */
    private function requireAdmin(): void
    {
        if (!Security::isLoggedIn()) {
            header('Location: /connexion', true, 303);
            exit;
        }

        if (!Security::isAdmin()) {
            http_response_code(403);
            exit('Accès interdit : réservé aux administrateurs.');
        }
    }

    /**
     * Affiche le tableau de bord administrateur.
     */
    public function index(): void
    {
        $this->requireAdmin();

        require dirname(__DIR__)
            . '/Views/admin/index.php';
    }

    /**
     * Affiche la liste des employés.
     */
    public function users(): void
    {
        $this->requireAdmin();

        $users = (new User())->findAll();

        require dirname(__DIR__)
            . '/Views/admin/users.php';
    }

    /**
     * Affiche la liste des agences.
     */
    public function agencies(): void
    {
        $this->requireAdmin();

        $agencies = (new Agency())->findAllById();

        require dirname(__DIR__)
            . '/Views/admin/agencies.php';
    }

    /**
     * Affiche tous les trajets pour l'administrateur.
     */
    public function trips(): void
    {
        $this->requireAdmin();

        $trips = (new Trip())->findAllForAdmin();

        require dirname(__DIR__)
            . '/Views/admin/trips.php';
    }

}