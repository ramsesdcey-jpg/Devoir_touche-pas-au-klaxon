<?php

declare(strict_types=1);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Utilisateurs - Administration</title>
</head>
<body>
    <h1>Liste des utilisateurs</h1>

    <p><a href="/admin">Retour au tableau de bord</a></p>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Rôle</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars(
                        (string) $user['nom'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?></td>

                    <td><?= htmlspecialchars(
                        (string) $user['prenom'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?></td>

                    <td><?= htmlspecialchars(
                        (string) $user['email'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?></td>

                    <td><?= htmlspecialchars(
                        (string) $user['telephone'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?></td>

                    <td><?= htmlspecialchars(
                        (string) $user['role'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>