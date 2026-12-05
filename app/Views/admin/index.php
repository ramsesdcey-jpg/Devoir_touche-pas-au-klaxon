<?php

declare(strict_types=1);

use App\Core\Security;
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Administration - Touche pas au klaxon</title>
    </head>

    <body>
        <h1>Touche pas au klaxon 🚗</h1>
        <h2>Tableau de bord administrateur</h2>

        <p>
            Bienvenue,
            <?= htmlspecialchars(
                (string) $_SESSION['user']['prenom'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>
            !
        </p>

        
        <nav aria-label="Administration">
            <ul>
                <li>
                    <a href="/admin/utilisateurs">Utilisateurs</a>
                </li>
                <li>
                    <a href="/admin/agences">Agences</a>
                </li>
                <li>
                    <a href="/admin/trajets">Tous les trajets</a>
                </li>
                <li>
                    <a href="/">Accueil public</a>
                </li>
            </ul>
        </nav>

        <form method="POST" action="/deconnexion">
            <input type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars(
                    Security::csrfToken(),
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>">

            <button type="submit">Déconnexion</button>
        </form>
    </body>
</html>