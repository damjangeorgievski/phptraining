<?php

namespace App\Interfaces;

interface ClubInterface
{
    public function addPlayer(string $playerName, string $playerPosition, int $age);
}
