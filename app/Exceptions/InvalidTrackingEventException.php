<?php

namespace App\Exceptions;

use DomainException;
use Symfony\Component\HttpFoundation\Response;

class InvalidTrackingEventException extends DomainException
{
    public function __construct(string $message = "Tracking event timestamp violates chronological sequence.")
    {
        parent::__construct($message, Response::HTTP_UNPROCESSABLE_ENTITY);
    }
}
