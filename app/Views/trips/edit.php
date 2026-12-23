<?php

declare(strict_types=1);

/** @var array<string, mixed> $trip */
/** @var string|null $error */
/** @var array<int, array<string, mixed>> $agencies */

use App\Core\Security;

/**
 * Échappe une valeur avant affichage HTML.
 */
function e(mixed $value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

/**
 * Formate une date SQL pour un input datetime-local.
 */
function tripDate(string $value): string
{
    return date('Y-m-d\TH:i', strtotime($value));
}

$returnUrl = Security::isAdmin()
    ? '/admin/trajets'
    : '/';
?>

<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
            content="width=device-width, initial-scale=1.0">

        <title>Modifier un trajet - Touche pas au klaxon</title>

        <link rel="stylesheet" href="/assets/css/main.css">
    </head>

    <body>
        <?php require dirname(__DIR__) . '/partials/header.php'; ?>

        <main class="container py-5">
            <section class="content-panel">

                <h1 class="page-heading">
                    Modifier le trajet n°<?= (int) $trip['id_trajet'] ?>
                </h1>

                <p class="mb-4">
                    <a
                        href="<?= $returnUrl ?>"
                        class="btn btn-outline-secondary btn-sm"
                    >
                        Retour à la liste des trajets
                    </a>
                </p>

                <?php if (is_string($error)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= e($error) ?>
                    </div>
                <?php endif; ?>

                <form
                    method="POST"
                    action="/trajets/<?= (int) $trip['id_trajet'] ?>/modifier"
                >
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e(Security::csrfToken()) ?>"
                    >

                    <fieldset>
                        <legend class="fs-5 fw-semibold mb-3">
                            Informations du trajet
                        </legend>

                        <div class="row g-3">

                            <?php
                            foreach ([
                                'agence_depart' => 'id_agence_depart',
                                'agence_arrivee' => 'id_agence_arrivee',
                            ] as $field => $column):
                            ?>
                                <div class="col-md-6">

                                    <label
                                        for="<?= e($field) ?>"
                                        class="form-label"
                                    >
                                        <?= $field === 'agence_depart'
                                            ? 'Agence de départ'
                                            : "Agence d'arrivée" ?>
                                    </label>

                                    <select
                                        name="<?= e($field) ?>"
                                        id="<?= e($field) ?>"
                                        class="form-select"
                                        required
                                    >
                                        <?php foreach ($agencies as $agency): ?>
                                            <option
                                                value="<?= (int) $agency['id_agence'] ?>"
                                                <?php
                                                $selected = $old[$field]
                                                    ?? $trip[$column];

                                                echo (string) $selected
                                                    === (string) $agency['id_agence']
                                                    ? 'selected'
                                                    : '';
                                                ?>
                                            >
                                                <?= e($agency['ville']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                </div>
                            <?php endforeach; ?>

                            <div class="col-md-6">
                                <label
                                    for="depart_at"
                                    class="form-label"
                                >
                                    Date et heure de départ
                                </label>

                                <input
                                    type="datetime-local"
                                    id="depart_at"
                                    name="depart_at"
                                    class="form-control"
                                    value="<?= e(
                                        $old['depart_at']
                                        ?? tripDate($trip['depart_at'])
                                    ) ?>"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label
                                    for="arrivee_at"
                                    class="form-label"
                                >
                                    Date et heure d'arrivée
                                </label>

                                <input
                                    type="datetime-local"
                                    id="arrivee_at"
                                    name="arrivee_at"
                                    class="form-control"
                                    value="<?= e(
                                        $old['arrivee_at']
                                        ?? tripDate($trip['arrivee_at'])
                                    ) ?>"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label
                                    for="places_total"
                                    class="form-label"
                                >
                                    Places totales
                                </label>

                                <input
                                    type="number"
                                    id="places_total"
                                    name="places_total"
                                    class="form-control"
                                    min="1"
                                    value="<?= e(
                                        $old['places_total']
                                        ?? $trip['places_total']
                                    ) ?>"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label
                                    for="places_disponibles"
                                    class="form-label"
                                >
                                    Places disponibles
                                </label>

                                <input
                                    type="number"
                                    id="places_disponibles"
                                    name="places_disponibles"
                                    class="form-control"
                                    min="0"
                                    value="<?= e(
                                        $old['places_disponibles']
                                        ?? $trip['places_disponibles']
                                    ) ?>"
                                    required
                                >
                            </div>

                        </div>
                    </fieldset>

                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Enregistrer les modifications
                        </button>

                        <a
                            href="<?= $returnUrl ?>"
                            class="btn btn-outline-secondary"
                        >
                            Annuler
                        </a>
                    </div>
                </form>

            </section>
        </main>

        <?php require dirname(__DIR__) . '/partials/footer.php'; ?>
    </body>
</html>