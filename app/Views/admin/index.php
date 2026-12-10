<?php

declare(strict_types=1);
?>

<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
            content="width=device-width, initial-scale=1.0">

        <title>Administration - Touche pas au klaxon</title>

        <link rel="stylesheet" href="/assets/css/main.css">
    </head>

    <body>
        <?php require dirname(__DIR__) . '/partials/header.php'; ?>

        <main class="container py-5">

            <section>
                <h1 class="page-heading">
                    Tableau de bord administrateur
                </h1>

                <p class="lead mb-4">
                    Bienvenue,
                    <?= htmlspecialchars(
                        (string) $_SESSION['user']['prenom'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                    !
                </p>

                <p class="text-muted mb-4">
                    Sélectionnez une rubrique pour gérer
                    les informations de l'application.
                </p>

                <div class="row g-4">

                    <!-- Utilisateurs -->
                    <div class="col-12 col-md-6">
                        <article class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h2 class="card-title h5">
                                    Utilisateurs
                                </h2>

                                <p class="card-text">
                                    Consulter la liste des employés
                                    de l'entreprise.
                                </p>

                                <a
                                    href="/admin/utilisateurs"
                                    class="btn btn-primary"
                                >
                                    Voir les utilisateurs
                                </a>
                            </div>
                        </article>
                    </div>

                    <!-- Agences -->
                    <div class="col-12 col-md-6">
                        <article class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h2 class="card-title h5">
                                    Agences
                                </h2>

                                <p class="card-text">
                                    Consulter, ajouter, modifier
                                    ou supprimer des agences.
                                </p>

                                <a
                                    href="/admin/agences"
                                    class="btn btn-primary"
                                >
                                    Gérer les agences
                                </a>
                            </div>
                        </article>
                    </div>

                    <!-- Trajets -->
                    <div class="col-12 col-md-6">
                        <article class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h2 class="card-title h5">
                                    Trajets
                                </h2>

                                <p class="card-text">
                                    Consulter tous les trajets,
                                    y compris les trajets passés
                                    ou complets.
                                </p>

                                <a
                                    href="/admin/trajets"
                                    class="btn btn-primary"
                                >
                                    Gérer les trajets
                                </a>
                            </div>
                        </article>
                    </div>

                    <!-- Accueil -->
                    <div class="col-12 col-md-6">
                        <article class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h2 class="card-title h5">
                                    Accueil
                                </h2>

                                <p class="card-text">
                                    Consulter les trajets
                                    disponibles pour les employés.
                                </p>

                                <a
                                    href="/"
                                    class="btn btn-outline-primary"
                                >
                                    Voir les trajets disponibles
                                </a>
                            </div>
                        </article>
                    </div>

                </div>
            </section>

        </main>

        <?php require dirname(__DIR__) . '/partials/footer.php'; ?>
    </body>
</html>