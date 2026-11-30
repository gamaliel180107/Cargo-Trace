<?php

namespace App\Policies;

use App\Models\Shipment;
use App\Models\User;

class ShipmentPolicy
{
    /**
     * Perform pre-authorization checks.
     * Admins have universal superuser access.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    /**
     * Determine whether the user can view any shipments.
     */
    public function viewAny(User $user): bool
    {
        // Admin and operator can list all shipments; customers list their own filtered shipments
        return true;
    }

    /**
     * Determine whether the user can view the specific shipment.
     */
    public function view(User $user, Shipment $shipment): bool
    {
        if ($user->isOperator()) {
            return true;
        }

        if ($user->isCustomer()) {
            return (int) $user->id === (int) $shipment->customer_id;
        }

        return false;
    }

    /**
     * Determine whether the user can create shipments.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isOperator() || $user->isCustomer();
    }

    /**
     * Determine whether the user can update the shipment.
     */
    public function update(User $user, Shipment $shipment): bool
    {
        // Only administrators and operators can advance operational parameters
        return $user->isAdmin() || $user->isOperator();
    }

    /**
     * Determine whether the user can delete the shipment.
     */
    public function delete(User $user, Shipment $shipment): bool
    {
        // Only admin can delete shipments
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can add tracking events to the shipment.
     */
    public function addTracking(User $user, Shipment $shipment): bool
    {
        return $user->isAdmin() || $user->isOperator();
    }

    /**
     * Determine whether the user can report or resolve exceptions for the shipment.
     */
    public function manageExceptions(User $user, Shipment $shipment): bool
    {
        return $user->isAdmin() || $user->isOperator();
    }
}
