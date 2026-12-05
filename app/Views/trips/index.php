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
        <title>Touche pas au klaxon</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX"
        crossorigin="anonymous"
    >
    </head>

    <body>
        <h1>Touche pas au klaxon</h1>

        <?php if (Security::isLoggedIn()): ?>
            <p>
                Bienvenue,
                <?= htmlspecialchars(
                    (string) $_SESSION['user']['prenom'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
                <?= htmlspecialchars(
                    (string) $_SESSION['user']['nom'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </p>

            <p>
                <a href="/trajets/nouveau">
                    Proposer un trajet
                </a>
            </p>

        
            <?php if (Security::isAdmin()): ?>
                <p>Compte administrateur</p>

                <p>
                    <a href="/admin">
                        Accéder au tableau de bord administrateur
                    </a>
                </p>
            <?php endif; ?>

            <form method="POST" action="/deconnexion">
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= Security::csrfToken() ?>"
                >
                <button type="submit">Déconnexion</button>
            </form>
        <?php else: ?>
            <a href="/connexion">Se connecter</a>
        <?php endif; ?>

        <?php
        $flash = $_SESSION['flash_success'] ?? null;
        unset($_SESSION['flash_success']);
        ?>

        <?php if (is_string($flash)): ?>
            <p role="status" style="color: green;">
                <?= htmlspecialchars(
                    $flash,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </p>
        <?php endif; ?>

        <h2>Trajets disponibles</h2>

        <?php if (empty($trips)): ?>
            <p>Aucun trajet disponible pour le moment.</p>
        <?php else: ?>
            <table border="1" cellpadding="10">
                <thead>
                    <tr>
                        <th>Départ</th>
                        <th>Date de départ</th>
                        <th>Arrivée</th>
                        <th>Date d'arrivée</th>
                        <th>Places disponibles</th>
                        
                        <?php if (Security::isLoggedIn()): ?>
                            <th>Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($trips as $trip): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars(
                                    $trip['ville_depart'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= date(
                                    'd/m/Y H:i',
                                    strtotime($trip['depart_at'])
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $trip['ville_arrivee'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= date(
                                    'd/m/Y H:i',
                                    strtotime($trip['arrivee_at'])
                                ) ?>
                            </td>

                            
                            <td>
                                <?= (int) $trip['places_disponibles'] ?>
                            </td>

                            <?php if (Security::isLoggedIn()): ?>
                                <td>
                                    <?php
                                    $canManage = Security::isAdmin()
                                        || (int) $trip['id_utilisateur']
                                            === (int) $_SESSION['user']['id'];
                                    ?>

                                    <?php if (isset($tripDetails[(int) $trip['id_trajet']])): ?>
                                        <button
                                            type="button"
                                            class="btn btn-primary btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#detailsTrajet<?= (int) $trip['id_trajet'] ?>"
                                        >
                                            Détails
                                        </button>
                                    <?php endif; ?>

                                    <?php if ($canManage): ?>
                                        <a href="/trajets/<?= (int) $trip['id_trajet'] ?>/modifier">
                                            Modifier
                                        </a>

                                        <form method="POST"
                                            action="/trajets/<?= (int) $trip['id_trajet'] ?>/supprimer"
                                            onsubmit="return confirm('Supprimer ce trajet ?');"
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
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>

                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <?php if (Security::isLoggedIn()): ?>
            <?php foreach ($tripDetails as $tripId => $detail): ?>
                <?php
                require __DIR__
                    . '/partials/details-modal.php';
                ?>
            <?php endforeach; ?>
        <?php endif; ?>
    
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu"
        crossorigin="anonymous">
    </script>

    </body>
</html>
