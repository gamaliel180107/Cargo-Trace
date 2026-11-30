<?php

namespace App\Exceptions;

use DomainException;
use Symfony\Component\HttpFoundation\Response;

class InvalidStatusTransitionException extends DomainException
{
    protected string $currentStatus;
    protected string $attemptedStatus;

    public function __construct(string $currentStatus, string $attemptedStatus, ?string $customMessage = null)
    {
        $this->currentStatus = $currentStatus;
        $this->attemptedStatus = $attemptedStatus;

        $message = $customMessage ?? "Invalid status transition from '{$currentStatus}' to '{$attemptedStatus}'. Reverting or illegal state progression is prohibited by CargoTrace lifecycle policies.";

        parent::__construct($message, Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    public function getCurrentStatus(): string
    {
        return $this->currentStatus;
    }

    public function getAttemptedStatus(): string
    {
        return $this->attemptedStatus;
    }
}
