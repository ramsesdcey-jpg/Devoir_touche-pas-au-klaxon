<?php

declare(strict_types=1);
?>

<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
            content="width=device-width, initial-scale=1.0">

        <title>Utilisateurs - Administration</title>

        <link rel="stylesheet" href="/assets/css/main.css">
    </head>

    <body>
        <?php require dirname(__DIR__) . '/partials/header.php'; ?>

        <main class="container py-5">
            <section class="content-panel">

                <h1 class="page-heading">
                    Liste des utilisateurs
                </h1>

                <p class="mb-4">
                    <a
                        href="/admin"
                        class="btn btn-outline-secondary btn-sm"
                    >
                        Retour au tableau de bord
                    </a>
                </p>

                <p class="text-muted">
                    Retrouvez les employés enregistrés
                    dans l'application.
                </p>

                <?php if (empty($users)): ?>

                    <div class="alert alert-info" role="status">
                        Aucun utilisateur enregistré.
                    </div>

                <?php else: ?>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">

                            <thead>
                                <tr>
                                    <th scope="col">Nom</th>
                                    <th scope="col">Prénom</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Téléphone</th>
                                    <th scope="col">Rôle</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($users as $employee): ?>
                                    <tr>
                                        <td>
                                            <?= htmlspecialchars(
                                                (string) $employee['nom'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars(
                                                (string) $employee['prenom'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars(
                                                (string) $employee['email'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars(
                                                (string) $employee['telephone'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </td>

                                        <td>
                                            <?php if ($employee['role'] === 'admin'): ?>
                                                <span class="badge text-bg-primary">
                                                    Administrateur
                                                </span>
                                            <?php else: ?>
                                                <span class="badge text-bg-secondary">
                                                    Employé
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>

                        </table>
                    </div>

                <?php endif; ?>

            </section>
        </main>

        <?php require dirname(__DIR__) . '/partials/footer.php'; ?>
    </body>
</html>