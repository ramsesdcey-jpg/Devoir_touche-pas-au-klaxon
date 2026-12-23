<?php

declare(strict_types=1);

/** @var array<int, array<string, mixed>> $tripDetails */

use App\Core\Security;

?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
            content="width=device-width, initial-scale=1.0">
        <title>Touche pas au klaxon</title>
        
        <link rel="stylesheet" href="/assets/css/main.css">
    </head>

    <body>
        <?php require dirname(__DIR__) . '/partials/header.php'; ?>

            <main class="container py-5">
                <section class="content-panel">

                    <?php
                    $flash = $_SESSION['flash_success'] ?? null;
                    unset($_SESSION['flash_success']);
                    ?>

                    <?php if (is_string($flash)): ?>
                        <div class="alert alert-success" role="status">
                            <?= htmlspecialchars(
                                $flash,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </div>
                    <?php endif; ?>

                    <h1 class="page-heading">Trajets proposés</h1>

                    <?php if (empty($trips)): ?>
                        <p>Aucun trajet disponible pour le moment.</p>
                    <?php else: ?>
                        
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">Départ</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Heure</th>
                                        <th scope="col">Destination</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Heure</th>
                                        <th scope="col">Places</th>

                                        <?php if (Security::isLoggedIn()): ?>
                                            <th scope="col">Actions</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php foreach ($trips as $trip): ?>
                                        <tr>
                                            <td>
                                                <?= htmlspecialchars(
                                                    (string) $trip['ville_depart'],
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>
                                            </td>

                                            <td>
                                                <?= date(
                                                    'd/m/Y',
                                                    strtotime($trip['depart_at'])
                                                ) ?>
                                            </td>

                                            <td>
                                                <?= date(
                                                    'H:i',
                                                    strtotime($trip['depart_at'])
                                                ) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars(
                                                    (string) $trip['ville_arrivee'],
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>
                                            </td>

                                            <td>
                                                <?= date(
                                                    'd/m/Y',
                                                    strtotime($trip['arrivee_at'])
                                                ) ?>
                                            </td>

                                            <td>
                                                <?= date(
                                                    'H:i',
                                                    strtotime($trip['arrivee_at'])
                                                ) ?>
                                            </td>

                                            <td>
                                                <?= (int) $trip['places_disponibles'] ?>
                                            </td>

                                            <?php if (Security::isLoggedIn()): ?>
                                                <td class="actions-cell">
                                                    <?php
                                                    $tripId = (int) $trip['id_trajet'];

                                                    $canManage = Security::isAdmin()
                                                        || (int) $trip['id_utilisateur']
                                                            === (int) $_SESSION['user']['id'];
                                                    ?>

                                                    <div class="d-flex gap-2">
                                                        <?php if (isset($tripDetails[$tripId])): ?>
                                                            <button
                                                                type="button"
                                                                class="btn btn-outline-primary btn-sm"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#detailsTrajet<?= $tripId ?>"
                                                                aria-label="Voir les détails du trajet <?= $tripId ?>"
                                                                title="Détails"
                                                            >
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    width="18" height="18"
                                                                    viewBox="0 0 24 24"
                                                                    fill="none"
                                                                    stroke="currentColor"
                                                                    stroke-width="2"
                                                                    stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    aria-hidden="true">
                                                                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                                                                    <circle cx="12" cy="12" r="3"/>
                                                                </svg>
                                                            </button>
                                                        <?php endif; ?>

                                                        <?php if ($canManage): ?>
                                                            <a
                                                                href="/trajets/<?= $tripId ?>/modifier"
                                                                class="btn btn-outline-primary btn-sm"
                                                                aria-label="Modifier le trajet <?= $tripId ?>"
                                                                title="Modifier"
                                                            >
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    width="18" height="18"
                                                                    viewBox="0 0 24 24"
                                                                    fill="none"
                                                                    stroke="currentColor"
                                                                    stroke-width="2"
                                                                    stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    aria-hidden="true">
                                                                    <path d="M12 20h9"/>
                                                                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L9 17l-4 1 1-4Z"/>
                                                                </svg>
                                                            </a>

                                                            <form
                                                                method="POST"
                                                                action="/trajets/<?= $tripId ?>/supprimer"
                                                                onsubmit="return confirm('Supprimer ce trajet ?');"
                                                                class="m-0"
                                                            >
                                                                <input
                                                                    type="hidden"
                                                                    name="csrf_token"
                                                                    value="<?= htmlspecialchars(
                                                                        Security::csrfToken(),
                                                                        ENT_QUOTES,
                                                                        'UTF-8'
                                                                    ) ?>"
                                                                >

                                                                <button
                                                                    type="submit"
                                                                    class="btn btn-outline-danger btn-sm"
                                                                    aria-label="Supprimer le trajet <?= $tripId ?>"
                                                                    title="Supprimer"
                                                                >
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        width="18" height="18"
                                                                        viewBox="0 0 24 24"
                                                                        fill="none"
                                                                        stroke="currentColor"
                                                                        stroke-width="2"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                        aria-hidden="true">
                                                                        <path d="M3 6h18"/>
                                                                        <path d="M8 6V4h8v2"/>
                                                                        <path d="M19 6l-1 14H6L5 6"/>
                                                                        <path d="M10 10v7"/>
                                                                        <path d="M14 10v7"/>
                                                                    </svg>
                                                                </button>
                                                            </form>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    <?php endif; ?>

                </section>
            </main>

        <?php if (Security::isLoggedIn()): ?>
            <?php foreach ($tripDetails as $tripId => $detail): ?>
                <?php
                require __DIR__ . '/partials/details-modal.php';
                ?>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php require dirname(__DIR__) . '/partials/footer.php'; ?>
            
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu"
            crossorigin="anonymous">
        </script>

    </body>
</html>