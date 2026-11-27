<?php

declare(strict_types=1);

namespace App\Core;

class Security
{
    /**
     * Démarre une session sécurisée.
     */
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');

        session_set_cookie_params([
            'httponly' => true,
            'secure' => !empty($_SERVER['HTTPS'])
                && $_SERVER['HTTPS'] !== 'off',
            'samesite' => 'Lax',
            'path' => '/',
        ]);

        session_start();
    }

    /**
     * Fournit un jeton de protection des formulaires.
     */
    public static function csrfToken(): string
    {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] =
                bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * Vérifie le jeton envoyé par un formulaire.
     */
    public static function validCsrf(mixed $token): bool
    {
        return is_string($token)
            && hash_equals(self::csrfToken(), $token);
    }

    /**
     * Indique si un utilisateur est connecté.
     */
    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['user']['id']);
    }

    /**
     * Indique si l'utilisateur est administrateur.
     */
    public static function isAdmin(): bool
    {
        return self::isLoggedIn()
            && ($_SESSION['user']['role'] ?? '') === 'admin';
    }
}
