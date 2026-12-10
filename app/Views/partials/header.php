<?php

declare(strict_types=1);

use App\Core\Security;

$isLoggedIn = Security::isLoggedIn();
$isAdmin = Security::isAdmin();

$headerUser = $_SESSION['user'] ?? [];

$fullName = trim(
    (string) ($headerUser['prenom'] ?? '') . ' ' .
    (string) ($headerUser['nom'] ?? '')
);
?>

<header class="site-header py-3">
    <div class="container">
        <nav class="d-flex flex-wrap
                    align-items-center
                    justify-content-between gap-3"
             aria-label="Navigation principale">

            <a href="<?= $isAdmin ? '/admin' : '/' ?>"
               class="text-decoration-none fw-bold fs-5">
                Touche pas au klaxon
            </a>

            <div class="d-flex flex-wrap
                        align-items-center gap-3">

                <?php if (!$isLoggedIn): ?>

                    <a href="/connexion"
                       class="btn btn-light">
                        Connexion
                    </a>

                <?php else: ?>

                    <?php if ($isAdmin): ?>
                        <a href="/admin"
                           class="text-decoration-none">
                            Tableau de bord
                        </a>

                        <a href="/admin/trajets"
                           class="text-decoration-none">
                            Trajets
                        </a>

                        <a href="/admin/utilisateurs"
                           class="text-decoration-none">
                            Utilisateurs
                        </a>

                        <a href="/admin/agences"
                           class="text-decoration-none">
                            Agences
                        </a>
                    <?php endif; ?>

                    <a href="/trajets/nouveau"
                       class="btn btn-light btn-sm">
                        Proposer un trajet
                    </a>

                    <span class="fw-semibold">
                        <?= htmlspecialchars(
                            $fullName,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </span>

                    <form method="POST"
                          action="/deconnexion"
                          class="m-0">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= htmlspecialchars(
                                   Security::csrfToken(),
                                   ENT_QUOTES,
                                   'UTF-8'
                               ) ?>">

                        <button type="submit"
                                class="btn btn-outline-light btn-sm">
                            Déconnexion
                        </button>
                    </form>

                <?php endif; ?>

            </div>
        </nav>
    </div>
</header>