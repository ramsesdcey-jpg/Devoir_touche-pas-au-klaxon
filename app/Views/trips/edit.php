<?php

declare(strict_types=1);

use App\Core\Security;

function e(mixed $value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function tripDate(string $value): string
{
    return date('Y-m-d\TH:i', strtotime($value));
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un trajet</title>
</head>
<body>
    <h1>Touche pas au klaxon 🚗</h1>
    <h2>Modifier le trajet n°<?= (int) $trip['id_trajet'] ?></h2>

    <p><a href="/">Retour à l'accueil</a></p>

    <?php if (is_string($error)): ?>
        <p role="alert" style="color: red;">
            <?= e($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST"
          action="/trajets/<?= (int) $trip['id_trajet'] ?>/modifier">

        <input type="hidden"
               name="csrf_token"
               value="<?= e(Security::csrfToken()) ?>">

        <?php
        foreach ([
            'agence_depart' => 'id_agence_depart',
            'agence_arrivee' => 'id_agence_arrivee',
        ] as $field => $column):
        ?>
            <p>
                <label for="<?= e($field) ?>">
                    <?= $field === 'agence_depart'
                        ? 'Agence de départ'
                        : "Agence d'arrivée" ?>
                </label>

                <select name="<?= e($field) ?>"
                        id="<?= e($field) ?>"
                        required>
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
            </p>
        <?php endforeach; ?>

        <p>
            <label for="depart_at">Départ</label>
            <input type="datetime-local"
                   id="depart_at"
                   name="depart_at"
                   value="<?= e(
                       $old['depart_at']
                       ?? tripDate($trip['depart_at'])
                   ) ?>"
                   required>
        </p>

        <p>
            <label for="arrivee_at">Arrivée</label>
            <input type="datetime-local"
                   id="arrivee_at"
                   name="arrivee_at"
                   value="<?= e(
                       $old['arrivee_at']
                       ?? tripDate($trip['arrivee_at'])
                   ) ?>"
                   required>
        </p>

        <p>
            <label for="places_total">Places totales</label>
            <input type="number"
                   id="places_total"
                   name="places_total"
                   min="1"
                   value="<?= e(
                       $old['places_total']
                       ?? $trip['places_total']
                   ) ?>"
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
                   value="<?= e(
                       $old['places_disponibles']
                       ?? $trip['places_disponibles']
                   ) ?>"
                   required>
        </p>

        <button type="submit">Enregistrer les modifications</button>
    </form>
</body>
</html>