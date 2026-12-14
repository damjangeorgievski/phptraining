<?php

namespace App\Exception;

class RouteNotFoundException extends \Exception
{
    protected $message = 'The page is not found';
}
