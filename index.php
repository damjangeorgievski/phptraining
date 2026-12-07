<?php

require __DIR__ . '/vendor/autoload.php';

$club = new \App\Club('Real Madrid', 'La Liga');

$club->addPlayer('Mbappe', 'Left Wing', 22);
