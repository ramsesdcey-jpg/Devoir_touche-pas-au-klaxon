<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Security;
use App\Models\Agency;
use PDOException;
use Throwable;

class AgencyManageController
{
    /**
     * Réserve les opérations aux administrateurs.
     */
    private function requireAdmin(): void
    {
        if (!Security::isLoggedIn()) {
            header('Location: /connexion', true, 303);
            exit;
        }

        if (!Security::isAdmin()) {
            http_response_code(403);
            exit('Accès interdit.');
        }
    }

    /**
     * Vérifie le jeton CSRF du formulaire.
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
     * Vérifie le nom d'une ville.
     */
    private function validCity(mixed $value): ?string
    {
        if (!is_string($value)) {
            return null;
        }

        $ville = trim($value);

        if (
            $ville === ''
            || strlen($ville) > 100
            || preg_match('/[\x00-\x1F\x7F]/', $ville)
        ) {
            return null;
        }

        return $ville;
    }

    /**
     * Affiche le formulaire de création.
     */
    public function create(): void
    {
        $this->requireAdmin();

        $agency = null;
        $title = 'Ajouter une agence';
        $action = '/admin/agences/nouvelle';

        $this->showForm($agency, $title, $action);
    }

    /**
     * Enregistre une nouvelle agence.
     */
    public function store(): void
    {
        $this->requireAdmin();
        $this->checkCsrf();

        $ville = $this->validCity($_POST['ville'] ?? null);

        if ($ville === null) {
            $this->formError(
                '/admin/agences/nouvelle',
                'Le nom de la ville est invalide.'
            );
        }

        try {
            (new Agency())->create($ville);
        } catch (PDOException $exception) {
            error_log($exception->getMessage());

            $this->formError(
                '/admin/agences/nouvelle',
                'Impossible de créer cette agence. '
                . 'Vérifie notamment que la ville n’existe pas déjà.'
            );
        } catch (Throwable $exception) {
            error_log($exception->getMessage());

            $this->formError(
                '/admin/agences/nouvelle',
                'Une erreur est survenue.'
            );
        }

        $_SESSION['flash_success'] =
            'Agence créée avec succès !';

        header('Location: /admin/agences', true, 303);
        exit;
    }

    /**
     * Affiche le formulaire de modification.
     */
    public function edit(int $id): void
    {
        $this->requireAdmin();

        $agency = (new Agency())->findById($id);

        if ($agency === false) {
            http_response_code(404);
            exit('Agence introuvable.');
        }

        $title = 'Modifier une agence';
        $action = "/admin/agences/$id/modifier";

        $this->showForm($agency, $title, $action);
    }

    /**
     * Enregistre la modification d'une agence.
     */
    public function update(int $id): void
    {
        $this->requireAdmin();
        $this->checkCsrf();

        $agencyModel = new Agency();

        if ($agencyModel->findById($id) === false) {
            http_response_code(404);
            exit('Agence introuvable.');
        }

        $ville = $this->validCity($_POST['ville'] ?? null);
        $url = "/admin/agences/$id/modifier";

        if ($ville === null) {
            $this->formError(
                $url,
                'Le nom de la ville est invalide.'
            );
        }

        try {
            $agencyModel->update($id, $ville);
        } catch (PDOException $exception) {
            error_log($exception->getMessage());

            $this->formError(
                $url,
                'Modification impossible. '
                . 'Cette ville existe peut-être déjà.'
            );
        } catch (Throwable $exception) {
            error_log($exception->getMessage());

            $this->formError(
                $url,
                'Une erreur est survenue.'
            );
        }

        $_SESSION['flash_success'] =
            'Agence modifiée avec succès !';

        header('Location: /admin/agences', true, 303);
        exit;
    }

    /**
     * Supprime une agence non utilisée.
     */
    public function delete(int $id): void
    {
        $this->requireAdmin();
        $this->checkCsrf();

        try {
            $deleted = (new Agency())->delete($id);

            if ($deleted) {
                $_SESSION['flash_success'] =
                    'Agence supprimée avec succès !';
            } else {
                $_SESSION['agency_error'] =
                    'Agence introuvable.';
            }
        } catch (PDOException $exception) {
            error_log($exception->getMessage());

            $_SESSION['agency_error'] =
                'Suppression impossible. Cette agence '
                . 'est peut-être utilisée par un trajet.';
        } catch (Throwable $exception) {
            error_log($exception->getMessage());

            $_SESSION['agency_error'] =
                'Une erreur est survenue.';
        }

        header('Location: /admin/agences', true, 303);
        exit;
    }

    /**
     * Prépare et affiche le formulaire partagé.
     *
     * @param array<string, mixed>|null $agency
     */
    private function showForm(
        ?array $agency,
        string $title,
        string $action
    ): void {
        $error = $_SESSION['agency_error'] ?? null;
        $ville = $_SESSION['agency_old']
            ?? ($agency['ville'] ?? '');

        unset(
            $_SESSION['agency_error'],
            $_SESSION['agency_old']
        );

        require dirname(__DIR__)
            . '/Views/admin/agency-form.php';
    }

    /**
     * Redirige vers le formulaire après une erreur.
     */
    private function formError(
        string $url,
        string $message
    ): never {
        $_SESSION['agency_error'] = $message;

        $submitted = $_POST['ville'] ?? null;

        if (is_string($submitted)) {
            $_SESSION['agency_old'] = $submitted;
        }

        header('Location: ' . $url, true, 303);
        exit;
    }
}