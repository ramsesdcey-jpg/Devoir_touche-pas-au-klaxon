<?php

declare(strict_types=1);

use App\Core\Security;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Connexion - Touche pas au klaxon</title>
</head>
<body>
    <h1>Touche pas au klaxon</h1>
    <h2>Connexion</h2>

    <?php if ($error !== null): ?>
        <p role="alert" style="color: red;">
            <?= htmlspecialchars(
                (string) $error,
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="/connexion">
        <input
            type="hidden"
            name="csrf_token"
            value="<?= Security::csrfToken() ?>"
        >

        <div>
            <label for="email">Adresse email</label>
            <input
                type="email"
                id="email"
                name="email"
                required
                autocomplete="username"
            >
        </div>

        <div>
            <label for="password">Mot de passe</label>
            <input
                type="password"
                id="password"
                name="password"
                required
                autocomplete="current-password"
            >
        </div>

        <button type="submit">Se connecter</button>
    </form>

    <p><a href="/">Retour à l'accueil</a></p>
</body>
</html>