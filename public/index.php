<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Controllers\AuthController;
use App\Controllers\TripController;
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

$router->run();