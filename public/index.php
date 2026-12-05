<?php

declare(strict_types=1);

date_default_timezone_set('Europe/Paris');

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Controllers\AuthController;
use App\Controllers\TripController;
use App\Controllers\TripCreateController;
use App\Controllers\TripManageController;
use App\Controllers\AdminController;
use App\Controllers\AgencyManageController;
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

$router->get('/admin', function (): void {
    (new AdminController())->index();
});

$router->get('/admin/utilisateurs', function (): void {
    (new AdminController())->users();
});

$router->get('/admin/agences', function (): void {
    (new AdminController())->agencies();
});


$router->get('/admin/agences/nouvelle', function (): void {
    (new AgencyManageController())->create();
});

$router->post('/admin/agences/nouvelle', function (): void {
    (new AgencyManageController())->store();
});

$router->get(
    '/admin/agences/(\d+)/modifier',
    function (string $id): void {
        (new AgencyManageController())->edit((int) $id);
    }
);

$router->post(
    '/admin/agences/(\d+)/modifier',
    function (string $id): void {
        (new AgencyManageController())->update((int) $id);
    }
);

$router->post(
    '/admin/agences/(\d+)/supprimer',
    function (string $id): void {
        (new AgencyManageController())->delete((int) $id);
    }
);

$router->get('/admin/trajets', function (): void {
    (new AdminController())->trips();
});

$router->run();