<?php

namespace App\Policies;

use App\Models\ShipmentException;
use App\Models\Shipment;
use App\Models\User;

class ExceptionPolicy
{
    /**
     * Perform pre-authorization checks.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    /**
     * Determine whether the user can view exceptions for a shipment.
     */
    public function viewAny(User $user, ?Shipment $shipment = null): bool
    {
        if ($user->isOperator()) {
            return true;
        }

        if ($shipment && $user->isCustomer()) {
            return (int) $user->id === (int) $shipment->customer_id;
        }

        return true;
    }

    /**
     * Determine whether the user can view the specific exception.
     */
    public function view(User $user, ShipmentException $exception): bool
    {
        if ($user->isOperator()) {
            return true;
        }

        if ($user->isCustomer()) {
            return (int) $user->id === (int) $exception->shipment->customer_id;
        }

        return false;
    }

    /**
     * Determine whether the user can create an exception for the shipment.
     */
    public function create(User $user, ?Shipment $shipment = null): bool
    {
        // Operational exceptions must be recorded by operators or administrators
        return $user->isAdmin() || $user->isOperator();
    }

    /**
     * Determine whether the user can update/investigate/resolve the exception.
     */
    public function update(User $user, ShipmentException $exception): bool
    {
        return $user->isAdmin() || $user->isOperator();
    }

    /**
     * Determine whether the user can resolve the exception.
     */
    public function resolve(User $user, ShipmentException $exception): bool
    {
        return $user->isAdmin() || $user->isOperator();
    }

    /**
     * Determine whether the user can delete the exception.
     */
    public function delete(User $user, ShipmentException $exception): bool
    {
        return $user->isAdmin();
    }
}
