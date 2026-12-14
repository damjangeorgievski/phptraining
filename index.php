<?php

require __DIR__ . '/vendor/autoload.php';

$club = new \App\Club('Real Madrid', 'La Liga');

$club->addPlayer('Mbappe', 'Left Wing', 22);

echo $club->playerAge();

$date = new DateTime();

$router = new \App\Router();

$router->register('/phptraining/', [\App\Classes\HomeController::class, 'index']);

echo $router->resolve($_SERVER['REQUEST_URI']);
