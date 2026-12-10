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
        <meta name="viewport"
            content="width=device-width, initial-scale=1.0">

        <title>Agences - Administration</title>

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
                        Gestion des agences
                    </h1>

                    <a
                        href="/admin/agences/nouvelle"
                        class="btn btn-primary"
                    >
                        + Ajouter une agence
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

                <?php if (is_string($error)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= htmlspecialchars(
                            $error,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </div>
                <?php endif; ?>

                <?php if (empty($agencies)): ?>
                    <p>Aucune agence enregistrée.</p>
                <?php else: ?>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">

                            <thead>
                                <tr>
                                    <th scope="col">Identifiant</th>
                                    <th scope="col">Ville</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($agencies as $agency): ?>
                                    <?php
                                    $agencyId = (int) $agency['id_agence'];
                                    ?>

                                    <tr>
                                        <td>
                                            <?= $agencyId ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars(
                                                (string) $agency['ville'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </td>

                                        <td class="actions-cell">

                                            <div class="d-flex gap-2">

                                                <!-- Modifier -->
                                                <a
                                                    href="/admin/agences/<?= $agencyId ?>/modifier"
                                                    class="btn btn-outline-primary btn-sm"
                                                    aria-label="Modifier l'agence <?= $agencyId ?>"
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
                                                    action="/admin/agences/<?= $agencyId ?>/supprimer"
                                                    onsubmit="return confirm('Supprimer cette agence ?');"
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
                                                        aria-label="Supprimer l'agence <?= $agencyId ?>"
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