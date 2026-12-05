<?php

declare(strict_types=1);

use App\Core\Security;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>
        <?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>
    </title>
</head>
<body>
    <h1>Touche pas au klaxon 🚗</h1>

    <h2>
        <?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>
    </h2>

    <p>
        <a href="/admin/agences">
            Retour à la liste des agences
        </a>
    </p>

    <?php if (is_string($error)): ?>
        <p role="alert" style="color: red;">
            <?= htmlspecialchars(
                $error,
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </p>
    <?php endif; ?>

    <form method="POST"
          action="<?= htmlspecialchars(
              $action,
              ENT_QUOTES,
              'UTF-8'
          ) ?>">

        <input type="hidden"
               name="csrf_token"
               value="<?= htmlspecialchars(
                   Security::csrfToken(),
                   ENT_QUOTES,
                   'UTF-8'
               ) ?>">

        <p>
            <label for="ville">Ville</label>

            <input
                type="text"
                id="ville"
                name="ville"
                maxlength="100"
                value="<?= htmlspecialchars(
                    (string) $ville,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
                required
            >
        </p>

        <button type="submit">
            <?= $agency === null
                ? 'Ajouter l’agence'
                : 'Enregistrer les modifications' ?>
        </button>
    </form>
</body>
</html>