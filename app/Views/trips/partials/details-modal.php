<?php

declare(strict_types=1);

/** @var int $tripId */
/** @var array<string, mixed> $detail */

/**
 * Variables attendues :
 * $tripId : identifiant du trajet
 * $detail : coordonnées et places totales
 */
?>

<div
    class="modal fade"
    id="detailsTrajet<?= (int) $tripId ?>"
    tabindex="-1"
    aria-labelledby="titreTrajet<?= (int) $tripId ?>"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h2
                    class="modal-title fs-5"
                    id="titreTrajet<?= (int) $tripId ?>"
                >
                    Détails du trajet
                </h2>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Fermer"
                ></button>
            </div>

            <div class="modal-body">
                <p>
                    <strong>Conducteur :</strong>
                    <?= htmlspecialchars(
                        (string) $detail['prenom'] . ' '
                        . (string) $detail['nom'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </p>

                <p>
                    <strong>Téléphone :</strong>
                    <?= htmlspecialchars(
                        (string) $detail['telephone'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </p>

                <p>
                    <strong>Email :</strong>
                    <?= htmlspecialchars(
                        (string) $detail['email'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </p>

                <p>
                    <strong>Nombre total de places :</strong>
                    <?= (int) $detail['places_total'] ?>
                </p>
            </div>

            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >
                    Fermer
                </button>
            </div>

        </div>
    </div>
</div>