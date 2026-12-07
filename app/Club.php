<?php

namespace App;

use App\Exception\MissingPlayerNameException;
use App\Interfaces\ClubInterface;
use App\Traits\PlayerTrait;

class Club implements ClubInterface
{
    use PlayerTrait;

    protected string $name;
    protected string $league;
    protected array $players = [];
    protected int $age;

    public function __construct(string $name, string $league)
    {
        $this->name = $name;
        $this->league = $league;
    }

    public function addPlayer(string $playerName, string $playerPosition, int $age)
    {
        if ($playerName == '') {
            throw new MissingPlayerNameException();
        }
        $this->players = array_merge($this->players, [
            'name' => $playerName,
            'position' => $playerPosition,
            'age' => $age,
        ]);
    }
}
