<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Controllers\TripController;
use Bramus\Router\Router;

$router = new Router();

$router->get('/', function (): void {
    $controller = new TripController();

    $controller->index();
});

$router->run();

