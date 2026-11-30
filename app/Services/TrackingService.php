<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\Location;
use App\Models\Notification;
use App\Exceptions\InvalidTrackingEventException;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TrackingService
{
    public function __construct(
        protected ShipmentService $shipmentService,
        protected EtaService $etaService,
        protected AuditService $auditService
    ) {}

    /**
     * Add a historical append-only tracking event to a shipment.
     *
     * Validates chronological sequence against the latest checkpoint,
     * advances shipment status adhering to state machine policies,
     * and triggers automatic ETA/delay re-evaluation.
     */
    public function addTrackingEvent(
        Shipment $shipment,
        array $data,
        ?int $userId = null,
        ?string $ipAddress = null
    ): TrackingEvent {
        return DB::transaction(function () use ($shipment, $data, $userId, $ipAddress) {
            $eventTime = isset($data['event_time']) 
                ? Carbon::parse($data['event_time']) 
                : Carbon::now();

            // 1. Chronological Sequence Validation
            $latestEvent = $shipment->trackingEvents()
                ->orderBy('event_time', 'desc')
                ->first();

            if ($latestEvent && $eventTime->lt($latestEvent->event_time)) {
                throw new InvalidTrackingEventException(
                    "Event time '{$eventTime->toDateTimeString()}' cannot be earlier than the latest recorded checkpoint at '{$latestEvent->event_time->toDateTimeString()}'."
                );
            }

            // 2. Resolve Location and Coordinates
            $locationId = $data['location_id'] ?? null;
            $location = $locationId ? Location::find($locationId) : null;

            $locationName = $data['location_name'] ?? null;
            $latitude = $data['latitude'] ?? null;
            $longitude = $data['longitude'] ?? null;

            if ($location) {
                $locationName = $locationName ?? "{$location->name}, {$location->city} ({$location->country})";
                $latitude = $latitude ?? $location->latitude;
                $longitude = $longitude ?? $location->longitude;
            }

            $locationName = $locationName ?? 'En Route Transit Coordinate';

            // 3. Status Transition Verification & Progression
            $targetStatus = $data['status'] ?? $shipment->current_status;
            $statusChanged = false;
            $oldStatus = $shipment->current_status;

            if ($targetStatus !== $shipment->current_status) {
                // Must adhere to state machine transitions
                $this->shipmentService->validateStatusTransition($shipment->current_status, $targetStatus);
                $shipment->current_status = $targetStatus;
                $statusChanged = true;
            }

            // 4. Create the Append-Only Tracking Event
            $event = TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'status' => $targetStatus,
                'event_time' => $eventTime,
                'location_id' => $location?->id,
                'location_name' => $locationName,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'description' => $data['description'] ?? "Checkpoint logged at {$locationName}.",
                'is_exception' => (bool) ($data['is_exception'] ?? false),
                'created_by' => $userId ?? auth()->id() ?? $shipment->customer_id,
            ]);

            // Save status change if applicable
            if ($statusChanged) {
                $shipment->save();

                // Audit status progression
                AuditService::log(
                    action: 'STATUS_PROGRESSION',
                    entityType: Shipment::class,
                    entityId: $shipment->id,
                    oldValues: ['current_status' => $oldStatus],
                    newValues: ['current_status' => $targetStatus],
                    userId: $userId,
                    ipAddress: $ipAddress
                );
            }

            // 5. Trigger ETA / Delay Re-evaluation
            if (isset($data['estimated_arrival'])) {
                $this->etaService->evaluateDelay($shipment, Carbon::parse($data['estimated_arrival']));
            } else {
                $this->etaService->evaluateDelay($shipment);
            }

            // 6. Audit Tracking Event Creation
            AuditService::log(
                action: 'ADD_TRACKING_EVENT',
                entityType: TrackingEvent::class,
                entityId: $event->id,
                oldValues: null,
                newValues: $event->toArray(),
                userId: $userId,
                ipAddress: $ipAddress
            );

            // 7. Customer Notification if status advanced or exception checkpoint flagged
            if ($statusChanged || $event->is_exception) {
                $title = $event->is_exception 
                    ? "Checkpoint Exception: {$shipment->shipment_number}" 
                    : "Checkpoint Status: {$targetStatus}";

                Notification::create([
                    'user_id' => $shipment->customer_id,
                    'shipment_id' => $shipment->id,
                    'title' => $title,
                    'message' => "Checkpoint reached at {$locationName}. {$event->description}",
                    'is_read' => false,
                ]);
            }

            return $event;
        });
    }
}
