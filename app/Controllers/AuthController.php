<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Security;
use App\Models\User;

class AuthController
{
    /**
     * Affiche le formulaire de connexion.
     */
    public function showLogin(): void
    {
        if (Security::isLoggedIn()) {
            header('Location: /', true, 303);
            exit;
        }

        $error = $_SESSION['login_error'] ?? null;
        unset($_SESSION['login_error']);

        require dirname(__DIR__) . '/Views/auth/login.php';
    }

    /**
     * Vérifie les identifiants et ouvre une session.
     */
    public function login(): void
    {
        if (!Security::validCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            echo 'Formulaire invalide. Rechargez la page.';
            return;
        }

        if (Security::isLoggedIn()) {
            header('Location: /', true, 303);
            exit;
        }

        $email = $_POST['email'] ?? null;
        $password = $_POST['password'] ?? null;

        if (
            !is_string($email)
            || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || !is_string($password)
            || $password === ''
            || strlen($password) > 1024
        ) {
            $this->loginFailed();
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (
            $user === false
            || !password_verify(
                $password,
                (string) $user['mot_de_passe']
            )
        ) {
            $this->loginFailed();
        }

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => (int) $user['id_utilisateur'],
            'nom' => $user['nom'],
            'prenom' => $user['prenom'],
            'role' => $user['role'],
        ];

        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['flash_success'] = 'Connexion réussie !';

        header('Location: /', true, 303);
        exit;
    }

    /**
     * Déconnecte l'utilisateur.
     */
    public function logout(): void
    {
        if (!Security::validCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            echo 'Formulaire invalide.';
            return;
        }

        $_SESSION = [];
        session_regenerate_id(true);

        $_SESSION['flash_success'] =
            'Vous êtes déconnecté.';

        header('Location: /', true, 303);
        exit;
    }

    /**
     * Redirige après un échec d'authentification.
     */
    private function loginFailed(): never
    {
        $_SESSION['login_error'] =
            'Email ou mot de passe incorrect.';

        header('Location: /connexion', true, 303);
        exit;
    }
}
