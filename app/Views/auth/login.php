<?php

declare(strict_types=1);

/** @var string|null $error */

use App\Core\Security;
?>

<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
            content="width=device-width, initial-scale=1.0">

        <title>Connexion - Touche pas au klaxon</title>

        <link rel="stylesheet" href="/assets/css/main.css">
    </head>

    <body>
        <?php require dirname(__DIR__) . '/partials/header.php'; ?>

        <main class="container py-5">

            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-5">

                    <section class="content-panel">

                        <h1 class="page-heading text-center">
                            Connexion
                        </h1>

                        <p class="text-center text-muted mb-4">
                            Connectez-vous pour proposer un trajet
                            ou consulter les coordonnées
                            des conducteurs.
                        </p>

                        <?php if ($error !== null): ?>
                            <div class="alert alert-danger" role="alert">
                                <?= htmlspecialchars(
                                    (string) $error,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="/connexion">

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= htmlspecialchars(
                                    Security::csrfToken(),
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                            >

                            <div class="mb-3">
                                <label
                                    for="email"
                                    class="form-label"
                                >
                                    Adresse email
                                </label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control"
                                    required
                                    autocomplete="username"
                                >
                            </div>

                            <div class="mb-4">
                                <label
                                    for="password"
                                    class="form-label"
                                >
                                    Mot de passe
                                </label>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control"
                                    required
                                    autocomplete="current-password"
                                >
                            </div>

                            <button
                                type="submit"
                                class="btn btn-primary w-100"
                            >
                                Se connecter
                            </button>

                        </form>

                        <div class="text-center mt-4">
                            <a href="/" class="text-decoration-none">
                                Retour à l'accueil
                            </a>
                        </div>

                    </section>

                </div>
            </div>

        </main>

        <?php require dirname(__DIR__) . '/partials/footer.php'; ?>
    </body>
</html>