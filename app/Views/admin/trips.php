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
    <title>Trajets - Administration</title>
</head>
<body>
    <h1>Touche pas au klaxon 🚗</h1>
    <h2>Gestion des trajets</h2>

    <p>
        <a href="/admin">Retour au tableau de bord</a>
    </p>

    <p>
        <a href="/trajets/nouveau">Proposer un trajet</a>
    </p>

    <?php if (is_string($flash)): ?>
        <p role="status" style="color: green;">
            <?= htmlspecialchars(
                $flash,
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </p>
    <?php endif; ?>

    <?php if (empty($trips)): ?>
        <p>Aucun trajet enregistré.</p>
    <?php else: ?>

        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Départ</th>
                    <th>Arrivée</th>
                    <th>Date de départ</th>
                    <th>Date d'arrivée</th>
                    <th>Conducteur</th>
                    <th>Places</th>
                    <th>État</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($trips as $trip): ?>
                    <?php
                    $isPast = strtotime(
                        $trip['depart_at']
                    ) <= time();

                    $isFull =
                        (int) $trip['places_disponibles'] === 0;

                    $status = $isPast
                        ? 'Passé'
                        : ($isFull ? 'Complet' : 'Disponible');
                    ?>

                    <tr>
                        <td>
                            <?= (int) $trip['id_trajet'] ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $trip['ville_depart'],
                                ENT_QUOTES,
                                'UTF-8'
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
                                strtotime($trip['depart_at'])
                            ) ?>
                        </td>

                        <td>
                            <?= date(
                                'd/m/Y H:i',
                                strtotime($trip['arrivee_at'])
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $trip['prenom'] . ' ' . $trip['nom'],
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
                            <?= $status ?>
                        </td>

                        <td>
                            <a href="/trajets/<?= (int) $trip['id_trajet'] ?>/modifier">
                                Modifier
                            </a>

                            <form
                                method="POST"
                                action="/trajets/<?= (int) $trip['id_trajet'] ?>/supprimer"
                                onsubmit="return confirm('Supprimer ce trajet ?');"
                                style="display: inline;"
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

                                <button type="submit">
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>
</body>
</html>