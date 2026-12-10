<?php

declare(strict_types=1);

use App\Core\Security;

$flash = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_success']);
?>

<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
            content="width=device-width, initial-scale=1.0">

        <title>Trajets - Administration</title>

        <link rel="stylesheet" href="/assets/css/main.css">
    </head>

    <body>
        <?php require dirname(__DIR__) . '/partials/header.php'; ?>

        <main class="container py-5">
            <section class="content-panel">

                <div class="d-flex flex-wrap
                            justify-content-between
                            align-items-center gap-3 mb-4">

                    <h1 class="page-heading mb-0">
                        Gestion des trajets
                    </h1>

                    <a
                        href="/trajets/nouveau"
                        class="btn btn-primary"
                    >
                        + Proposer un trajet
                    </a>
                </div>

                <p class="mb-4">
                    <a
                        href="/admin"
                        class="btn btn-outline-secondary btn-sm"
                    >
                        Retour au tableau de bord
                    </a>
                </p>

                <?php if (is_string($flash)): ?>
                    <div class="alert alert-success" role="status">
                        <?= htmlspecialchars(
                            $flash,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </div>
                <?php endif; ?>

                <?php if (empty($trips)): ?>

                    <div class="alert alert-info" role="status">
                        Aucun trajet enregistré.
                    </div>

                <?php else: ?>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">

                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Départ</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Heure</th>
                                    <th scope="col">Destination</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Heure</th>
                                    <th scope="col">Conducteur</th>
                                    <th scope="col">Places</th>
                                    <th scope="col">État</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($trips as $trip): ?>
                                    <?php
                                    $tripId = (int) $trip['id_trajet'];

                                    $isPast = strtotime(
                                        $trip['depart_at']
                                    ) <= time();

                                    $isFull =
                                        (int) $trip['places_disponibles'] === 0;

                                    $status = $isPast
                                        ? 'Passé'
                                        : ($isFull ? 'Complet' : 'Disponible');

                                    $statusClass = match ($status) {
                                        'Passé' => 'text-bg-secondary',
                                        'Complet' => 'text-bg-danger',
                                        default => 'text-bg-success',
                                    };
                                    ?>

                                    <tr>
                                        <td>
                                            <?= $tripId ?>
                                        </td>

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
                                            <?= htmlspecialchars(
                                                (string) $trip['prenom'] . ' '
                                                . (string) $trip['nom'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </td>

                                        <td>
                                            <?= (int) $trip['places_disponibles'] ?>
                                            /
                                            <?= (int) $trip['places_total'] ?>
                                        </td>

                                        <td>
                                            <span class="badge <?= $statusClass ?>">
                                                <?= $status ?>
                                            </span>
                                        </td>

                                        <td class="actions-cell">
                                            <div class="d-flex gap-2">

                                                <!-- Modifier -->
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

                                                <!-- Supprimer -->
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

                                            </div>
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