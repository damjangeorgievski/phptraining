<?php

require __DIR__ . '/vendor/autoload.php';

use App\Club;

$club = new Club('Real Madrid', 'La Liga');

$club->addPlayer('Mbappe', 'Left Wing', 22);

echo '<pre>';
var_dump($club->playerAge());
echo '</pre>';
