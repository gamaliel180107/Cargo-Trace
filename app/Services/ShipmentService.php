<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\Location;
use App\Models\Notification;
use App\Exceptions\InvalidStatusTransitionException;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShipmentService
{
    public function __construct(
        protected EtaService $etaService,
        protected AuditService $auditService
    ) {}

    /**
     * Create a new shipment wrapped in a database transaction with audit logging and initial event.
     */
    public function createShipment(array $data, ?int $userId = null, ?string $ipAddress = null): Shipment
    {
        return DB::transaction(function () use ($data, $userId, $ipAddress) {
            $origin = Location::findOrFail($data['origin_location_id']);
            $destination = Location::findOrFail($data['destination_location_id']);

            // Generate unique shipment number if not provided
            $prefix = config('cargotrace.shipment_prefix', 'CT-SEAEU-');
            $shipmentNumber = $data['shipment_number'] 
                ?? ($prefix . date('Y') . '-' . strtoupper(Str::random(5)));

            // Prepare shipment payload
            $shipment = Shipment::create([
                'shipment_number' => $shipmentNumber,
                'customer_id' => $data['customer_id'],
                'carrier_id' => $data['carrier_id'],
                'origin_location_id' => $origin->id,
                'destination_location_id' => $destination->id,
                'cargo_type' => $data['cargo_type'],
                'weight_kg' => $data['weight_kg'],
                'volume_cbm' => $data['volume_cbm'] ?? null,
                'expected_departure' => $data['expected_departure'],
                'expected_arrival' => $data['expected_arrival'],
                'estimated_arrival' => $data['estimated_arrival'] ?? $data['expected_arrival'],
                'current_status' => Shipment::STATUS_CREATED,
                'is_delayed' => false,
                'delay_hours' => 0.00,
                'delay_severity' => null,
                'delay_reason' => null,
            ]);

            // Save line items if provided
            if (!empty($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $item) {
                    $shipment->items()->create([
                        'description' => $item['description'] ?? 'General Cargo Item',
                        'quantity' => $item['quantity'] ?? 1,
                        'unit' => $item['unit'] ?? 'PCS',
                        'weight_kg' => $item['weight_kg'] ?? 0.00,
                    ]);
                }
            }

            // Create initial CREATED tracking event checkpoint
            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'status' => Shipment::STATUS_CREATED,
                'event_time' => Carbon::now(),
                'location_id' => $origin->id,
                'location_name' => $origin->name . ', ' . $origin->city . ' (' . $origin->country . ')',
                'latitude' => $origin->latitude,
                'longitude' => $origin->longitude,
                'description' => 'Shipment registered in CargoTrace system. Cargo booking and loading documentation pending.',
                'is_exception' => false,
                'created_by' => $userId ?? $data['customer_id'],
            ]);

            // Deterministic ETA and delay calculation
            $this->etaService->evaluateDelay($shipment);

            // Audit Log
            AuditService::log(
                action: 'CREATE',
                entityType: Shipment::class,
                entityId: $shipment->id,
                oldValues: null,
                newValues: $shipment->fresh()->toArray(),
                userId: $userId,
                ipAddress: $ipAddress
            );

            // In-app Notification for customer
            Notification::create([
                'user_id' => $shipment->customer_id,
                'shipment_id' => $shipment->id,
                'title' => 'Shipment Registered: ' . $shipment->shipment_number,
                'message' => "Your shipment #{$shipment->shipment_number} ({$shipment->cargo_type}) from {$origin->city} to {$destination->city} has been created.",
                'is_read' => false,
            ]);

            return $shipment;
        });
    }

    /**
     * Update shipment details within database transaction and record audit logs.
     */
    public function updateShipment(Shipment $shipment, array $data, ?int $userId = null, ?string $ipAddress = null): Shipment
    {
        return DB::transaction(function () use ($shipment, $data, $userId, $ipAddress) {
            $oldValues = $shipment->toArray();

            // Validate status transition if status change is attempted in update payload
            if (isset($data['current_status']) && $data['current_status'] !== $shipment->current_status) {
                $this->validateStatusTransition($shipment->current_status, $data['current_status']);
            }

            // Update allowed attributes
            $shipment->fill($data);
            $shipment->save();

            // Re-evaluate delay if ETA or expected schedule changed
            if (isset($data['estimated_arrival']) || isset($data['expected_arrival'])) {
                $this->etaService->evaluateDelay($shipment);
            }

            // Audit Log
            AuditService::log(
                action: 'UPDATE',
                entityType: Shipment::class,
                entityId: $shipment->id,
                oldValues: $oldValues,
                newValues: $shipment->fresh()->toArray(),
                userId: $userId,
                ipAddress: $ipAddress
            );

            return $shipment;
        });
    }

    /**
     * Advance shipment status through strict finite state machine rules.
     *
     * Permissible lifecycle progression:
     * CREATED -> BOOKED -> PICKED_UP -> IN_TRANSIT -> DELIVERED (or CANCELLED)
     * Terminal states (DELIVERED, CANCELLED) cannot be reversed.
     */
    public function transitionStatus(
        Shipment $shipment,
        string $newStatus,
        array $context = [],
        ?int $userId = null,
        ?string $ipAddress = null
    ): Shipment {
        $this->validateStatusTransition($shipment->current_status, $newStatus);

        return DB::transaction(function () use ($shipment, $newStatus, $context, $userId, $ipAddress) {
            $previousStatus = $shipment->current_status;
            $oldValues = ['current_status' => $previousStatus];

            $shipment->current_status = $newStatus;

            if (isset($context['delay_reason'])) {
                $shipment->delay_reason = $context['delay_reason'];
            }

            $shipment->save();

            // Re-evaluate ETA/delay
            $this->etaService->evaluateDelay($shipment);

            // Record checkpoint tracking event for this transition
            $locationId = $context['location_id'] ?? null;
            $location = $locationId ? Location::find($locationId) : null;
            $locationName = $context['location_name'] ?? ($location ? "{$location->name}, {$location->city}" : "Checkpoint ({$newStatus})");
            $lat = $context['latitude'] ?? ($location?->latitude);
            $lng = $context['longitude'] ?? ($location?->longitude);
            $description = $context['description'] ?? "Shipment lifecycle status advanced from {$previousStatus} to {$newStatus}.";

            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'status' => $newStatus,
                'event_time' => $context['event_time'] ?? Carbon::now(),
                'location_id' => $location?->id,
                'location_name' => $locationName,
                'latitude' => $lat,
                'longitude' => $lng,
                'description' => $description,
                'is_exception' => $context['is_exception'] ?? false,
                'created_by' => $userId ?? auth()->id() ?? $shipment->customer_id,
            ]);

            // Audit Log
            AuditService::log(
                action: 'STATUS_TRANSITION',
                entityType: Shipment::class,
                entityId: $shipment->id,
                oldValues: $oldValues,
                newValues: ['current_status' => $newStatus],
                userId: $userId,
                ipAddress: $ipAddress
            );

            // In-app Notification for customer
            Notification::create([
                'user_id' => $shipment->customer_id,
                'shipment_id' => $shipment->id,
                'title' => "Status Updated: {$newStatus}",
                'message' => "Shipment #{$shipment->shipment_number} status has progressed to {$newStatus}. {$description}",
                'is_read' => false,
            ]);

            return $shipment;
        });
    }

    /**
     * Validate whether a status transition is legally permitted.
     * Throws InvalidStatusTransitionException on violation.
     */
    public function validateStatusTransition(string $currentStatus, string $newStatus): void
    {
        if ($currentStatus === $newStatus) {
            return;
        }

        $terminalStatuses = config('cargotrace.terminal_statuses', ['DELIVERED', 'CANCELLED']);

        // Terminal state enforcement
        if (in_array($currentStatus, $terminalStatuses, true)) {
            throw new InvalidStatusTransitionException(
                $currentStatus,
                $newStatus,
                "Cannot transition from terminal status '{$currentStatus}'. Reverting completed or cancelled shipments is strictly prohibited."
            );
        }

        // Permissible transitions check
        $allowedTransitions = config("cargotrace.allowed_transitions.{$currentStatus}", []);

        if (!in_array($newStatus, $allowedTransitions, true)) {
            $allowedList = empty($allowedTransitions) ? 'None' : implode(', ', $allowedTransitions);
            throw new InvalidStatusTransitionException(
                $currentStatus,
                $newStatus,
                "Invalid status transition from '{$currentStatus}' to '{$newStatus}'. Allowed next status: [{$allowedList}]."
            );
        }
    }
}
