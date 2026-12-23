<?php

namespace App\Exceptions;

use RuntimeException;

/** A rule of the system was broken (seat taken, hold expired, ...). */
class BusinessException extends RuntimeException
{
    public function __construct(string $message, public readonly int $status = 409)
    {
        parent::__construct($message);
    }
}
