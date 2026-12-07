<?php

namespace App\Exception;

class MissingPlayerNameException extends \Exception
{
    protected $message = 'The players name is missing';
}
