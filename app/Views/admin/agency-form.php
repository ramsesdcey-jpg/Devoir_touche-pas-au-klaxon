<?php

declare(strict_types=1);

/** @var string $title */
/** @var string $action */
/** @var array<string, mixed>|null $agency */
/** @var string $ville */
/** @var string|null $error */

use App\Core\Security;
?>

<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
            content="width=device-width, initial-scale=1.0">

        <title>
            <?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>
            - Touche pas au klaxon
        </title>

        <link rel="stylesheet" href="/assets/css/main.css">
    </head>

    <body>
        <?php require dirname(__DIR__) . '/partials/header.php'; ?>

        <main class="container py-5">

            <div class="row justify-content-center">
                <div class="col-12 col-md-9 col-lg-7">

                    <section class="content-panel">

                        <h1 class="page-heading">
                            <?= htmlspecialchars(
                                $title,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </h1>

                        <p class="text-muted mb-4">
                            <?= $agency === null
                                ? 'Renseignez le nom de la ville à ajouter.'
                                : 'Modifiez le nom de la ville sélectionnée.' ?>
                        </p>

                        <?php if (is_string($error)): ?>
                            <div class="alert alert-danger" role="alert">
                                <?= htmlspecialchars(
                                    $error,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </div>
                        <?php endif; ?>

                        <form
                            method="POST"
                            action="<?= htmlspecialchars(
                                $action,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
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

                            <div class="mb-4">
                                <label
                                    for="ville"
                                    class="form-label"
                                >
                                    Ville
                                </label>

                                <input
                                    type="text"
                                    id="ville"
                                    name="ville"
                                    class="form-control"
                                    maxlength="100"
                                    value="<?= htmlspecialchars(
                                        (string) $ville,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                                    required
                                >
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                <button
                                    type="submit"
                                    class="btn btn-primary"
                                >
                                    <?= $agency === null
                                        ? 'Ajouter l’agence'
                                        : 'Enregistrer les modifications' ?>
                                </button>

                                <a
                                    href="/admin/agences"
                                    class="btn btn-outline-secondary"
                                >
                                    Annuler
                                </a>
                            </div>
                        </form>

                    </section>

                </div>
            </div>

        </main>

        <?php require dirname(__DIR__) . '/partials/footer.php'; ?>
    </body>
</html>