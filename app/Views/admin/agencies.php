<?php

declare(strict_types=1);

use App\Core\Security;

$flash = $_SESSION['flash_success'] ?? null;
$error = $_SESSION['agency_error'] ?? null;

unset(
    $_SESSION['flash_success'],
    $_SESSION['agency_error']
);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Agences - Administration</title>
</head>
<body>
    <h1>Touche pas au klaxon 🚗</h1>
    <h2>Gestion des agences</h2>

    <p>
        <a href="/admin">Retour au tableau de bord</a>
    </p>

    <p>
        <a href="/admin/agences/nouvelle">
            Ajouter une agence
        </a>
    </p>

    <?php if (is_string($flash)): ?>
        <p role="status" style="color: green;">
            <?= htmlspecialchars(
                $flash,
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </p>
    <?php endif; ?>

    <?php if (is_string($error)): ?>
        <p role="alert" style="color: red;">
            <?= htmlspecialchars(
                $error,
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </p>
    <?php endif; ?>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Identifiant</th>
                <th>Ville</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($agencies as $agency): ?>
                <tr>
                    <td>
                        <?= (int) $agency['id_agence'] ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            (string) $agency['ville'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>

                    <td>
                        <a href="/admin/agences/<?= (int) $agency['id_agence'] ?>/modifier">
                            Modifier
                        </a>

                        <form method="POST"
                              action="/admin/agences/<?= (int) $agency['id_agence'] ?>/supprimer"
                              onsubmit="return confirm('Supprimer cette agence ?');"
                              style="display: inline;">

                            <input type="hidden"
                                   name="csrf_token"
                                   value="<?= htmlspecialchars(
                                       Security::csrfToken(),
                                       ENT_QUOTES,
                                       'UTF-8'
                                   ) ?>">

                            <button type="submit">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>