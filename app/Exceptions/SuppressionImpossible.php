<?php

namespace App\Exceptions;

use Exception;

class SuppressionImpossible extends Exception
{
    public function __construct(string $message = 'Suppression impossible : cet élément est encore utilisé.')
    {
        parent::__construct($message);
    }
}
