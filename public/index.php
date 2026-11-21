<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

$router = new Bramus\Router\Router();

$router->get('/', function (): void {
    echo '<h1>Touche pas au klaxon 🚗</h1>';
    echo '<p>Notre application MVC démarre !</p>';
});

$router->run();
