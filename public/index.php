<?php

declare(strict_types=1);

date_default_timezone_set('Europe/Paris');

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Controllers\AuthController;
use App\Controllers\TripController;
use App\Controllers\TripCreateController;
use App\Controllers\TripManageController;
use App\Core\Security;
use Bramus\Router\Router;

Security::startSession();

$router = new Router();

$router->get('/', function (): void {
    (new TripController())->index();
});

$router->get('/connexion', function (): void {
    (new AuthController())->showLogin();
});

$router->post('/connexion', function (): void {
    (new AuthController())->login();
});

$router->post('/deconnexion', function (): void {
    (new AuthController())->logout();
});

$router->get('/trajets/nouveau', function (): void {
    (new TripCreateController())->show();
});

$router->post('/trajets/nouveau', function (): void {
    (new TripCreateController())->store();
});


$router->get(
    '/trajets/(\d+)/modifier',
    function (string $id): void {
        (new TripManageController())->edit((int) $id);
    }
);

$router->post(
    '/trajets/(\d+)/modifier',
    function (string $id): void {
        (new TripManageController())->update((int) $id);
    }
);

$router->post(
    '/trajets/(\d+)/supprimer',
    function (string $id): void {
        (new TripManageController())->delete((int) $id);
    }
);

$router->run();