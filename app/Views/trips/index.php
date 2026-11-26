<?php

declare(strict_types=1);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Touche pas au klaxon</title>
</head>

<body>
    <h1>Touche pas au klaxon</h1>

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
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>