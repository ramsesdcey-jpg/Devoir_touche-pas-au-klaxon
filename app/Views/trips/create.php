<?php

declare(strict_types=1);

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
?>

<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
            content="width=device-width, initial-scale=1.0">

        <title>Proposer un trajet - Touche pas au klaxon</title>

        <link rel="stylesheet" href="/assets/css/main.css">
    </head>

    <body>
        <?php require dirname(__DIR__) . '/partials/header.php'; ?>

        <main class="container py-5">
            <section class="content-panel">

                <h1 class="page-heading">Proposer un trajet</h1>

                <p class="mb-4">
                    <a href="/" class="btn btn-outline-secondary btn-sm">
                        Retour à l'accueil
                    </a>
                </p>

                <?php if (is_string($error)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= e($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/trajets/nouveau">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e(Security::csrfToken()) ?>"
                    >

                    <!-- Informations du conducteur -->
                    <fieldset class="mb-4">
                        <legend class="fs-5 fw-semibold mb-3">
                            Informations du conducteur
                        </legend>

                        <p class="text-muted small">
                            Ces informations sont liées à votre compte
                            et ne peuvent pas être modifiées ici.
                        </p>

                        <div class="row g-3">
                            <?php
                            $personalFields = [
                                'nom' => 'Nom',
                                'prenom' => 'Prénom',
                                'email' => 'Adresse email',
                                'telephone' => 'Téléphone',
                            ];
                            ?>

                            <?php foreach ($personalFields as $field => $label): ?>
                                <div class="col-md-6">
                                    <label
                                        for="conducteur_<?= $field ?>"
                                        class="form-label"
                                    >
                                        <?= e($label) ?>
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="conducteur_<?= $field ?>"
                                        value="<?= e($user[$field] ?? '') ?>"
                                        readonly
                                    >
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>

                    <hr class="my-4">

                    <!-- Informations du trajet -->
                    <fieldset>
                        <legend class="fs-5 fw-semibold mb-3">
                            Informations du trajet
                        </legend>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="agence_depart"
                                    class="form-label">
                                    Agence de départ
                                </label>

                                <select
                                    id="agence_depart"
                                    name="agence_depart"
                                    class="form-select"
                                    required
                                >
                                    <option value="">
                                        Choisir une agence
                                    </option>

                                    <?php foreach ($agencies as $agency): ?>
                                        <option
                                            value="<?= (int) $agency['id_agence'] ?>"
                                            <?= (string) ($old['agence_depart'] ?? '')
                                                === (string) $agency['id_agence']
                                                ? 'selected' : '' ?>
                                        >
                                            <?= e($agency['ville']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="agence_arrivee"
                                    class="form-label">
                                    Agence d'arrivée
                                </label>

                                <select
                                    id="agence_arrivee"
                                    name="agence_arrivee"
                                    class="form-select"
                                    required
                                >
                                    <option value="">
                                        Choisir une agence
                                    </option>

                                    <?php foreach ($agencies as $agency): ?>
                                        <option
                                            value="<?= (int) $agency['id_agence'] ?>"
                                            <?= (string) ($old['agence_arrivee'] ?? '')
                                                === (string) $agency['id_agence']
                                                ? 'selected' : '' ?>
                                        >
                                            <?= e($agency['ville']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="depart_at"
                                    class="form-label">
                                    Date et heure de départ
                                </label>

                                <input
                                    type="datetime-local"
                                    id="depart_at"
                                    name="depart_at"
                                    class="form-control"
                                    value="<?= e($old['depart_at'] ?? '') ?>"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="arrivee_at"
                                    class="form-label">
                                    Date et heure d'arrivée
                                </label>

                                <input
                                    type="datetime-local"
                                    id="arrivee_at"
                                    name="arrivee_at"
                                    class="form-control"
                                    value="<?= e($old['arrivee_at'] ?? '') ?>"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="places_total"
                                    class="form-label">
                                    Places totales
                                </label>

                                <input
                                    type="number"
                                    id="places_total"
                                    name="places_total"
                                    class="form-control"
                                    min="1"
                                    value="<?= e($old['places_total'] ?? '4') ?>"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="places_disponibles"
                                    class="form-label">
                                    Places disponibles
                                </label>

                                <input
                                    type="number"
                                    id="places_disponibles"
                                    name="places_disponibles"
                                    class="form-control"
                                    min="0"
                                    value="<?= e($old['places_disponibles'] ?? '3') ?>"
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
                            Créer le trajet
                        </button>

                        <a href="/"
                        class="btn btn-outline-secondary">
                            Annuler
                        </a>
                    </div>

                </form>

            </section>
        </main>

        <?php require dirname(__DIR__) . '/partials/footer.php'; ?>
    </body>
</html>