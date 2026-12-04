<?php

declare(strict_types=1);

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
    <title>Proposer un trajet</title>
</head>

<body>
    <h1>Touche pas au klaxon 🚗</h1>
    <h2>Proposer un trajet</h2>

    <p><a href="/">Retour à l'accueil</a></p>

    <?php if (is_string($error)): ?>
        <p role="alert" style="color: red;">
            <?= e($error) ?>
        </p>
    <?php endif; ?>

    <h3>Vos coordonnées</h3>

    <p>
        Nom :
        <?= e($user['prenom']) ?>
        <?= e($user['nom']) ?>
    </p>
    <p>Email : <?= e($user['email']) ?></p>
    <p>Téléphone : <?= e($user['telephone']) ?></p>

    <form method="POST" action="/trajets/nouveau">
        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(Security::csrfToken()) ?>"
        >

        <p>
            <label for="agence_depart">Agence de départ</label>
            <select id="agence_depart"
                    name="agence_depart" required>
                <option value="">Choisir une agence</option>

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
        </p>

        <p>
            <label for="agence_arrivee">Agence d'arrivée</label>
            <select id="agence_arrivee"
                    name="agence_arrivee" required>
                <option value="">Choisir une agence</option>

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
        </p>

        <p>
            <label for="depart_at">Date et heure de départ</label>
            <input type="datetime-local"
                   id="depart_at"
                   name="depart_at"
                   value="<?= e($old['depart_at'] ?? '') ?>"
                   required>
        </p>

        <p>
            <label for="arrivee_at">Date et heure d'arrivée</label>
            <input type="datetime-local"
                   id="arrivee_at"
                   name="arrivee_at"
                   value="<?= e($old['arrivee_at'] ?? '') ?>"
                   required>
        </p>

        <p>
            <label for="places_total">Places totales</label>
            <input type="number"
                   id="places_total"
                   name="places_total"
                   min="1"
                   value="<?= e($old['places_total'] ?? '4') ?>"
                   required>
        </p>

        <p>
            <label for="places_disponibles">
                Places disponibles
            </label>
            <input type="number"
                   id="places_disponibles"
                   name="places_disponibles"
                   min="0"
                   value="<?= e($old['places_disponibles'] ?? '3') ?>"
                   required>
        </p>

        <button type="submit">Créer le trajet</button>
    </form>
</body>
</html>