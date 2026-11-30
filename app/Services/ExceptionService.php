<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ExceptionService
{
    public function __construct(
        protected EtaService $etaService,
        protected AuditService $auditService
    ) {}

    /**
     * Report and record a new operational shipment exception (CUSTOMS_HOLD, WEATHER_DELAY, etc.).
     *
     * Creates exception record with status 'OPEN', triggers customer in-app alert,
     * logs to audit trail, and optionally adjusts shipment delay metrics.
     */
    public function reportException(
        Shipment $shipment,
        array $data,
        ?int $reportedBy = null,
        ?string $ipAddress = null
    ): ShipmentException {
        return DB::transaction(function () use ($shipment, $data, $reportedBy, $ipAddress) {
            $detectedAt = isset($data['detected_at']) 
                ? Carbon::parse($data['detected_at']) 
                : Carbon::now();

            $exception = ShipmentException::create([
                'shipment_id' => $shipment->id,
                'exception_type' => $data['exception_type'],
                'severity' => $data['severity'] ?? ShipmentException::SEVERITY_MEDIUM,
                'status' => ShipmentException::STATUS_OPEN,
                'description' => $data['description'],
                'detected_at' => $detectedAt,
                'resolved_at' => null,
                'resolved_by' => null,
            ]);

            // Adjust delay hours if estimated slip hours are provided
            if (isset($data['delay_hours_impact']) && (float) $data['delay_hours_impact'] > 0) {
                $additionalHours = (float) $data['delay_hours_impact'];
                $currentEta = Carbon::parse($shipment->estimated_arrival ?? $shipment->expected_arrival);
                $newEta = $currentEta->addMinutes((int) ($additionalHours * 60));
                
                $this->etaService->evaluateDelay(
                    $shipment, 
                    $newEta, 
                    "Exception: {$data['exception_type']} - {$data['description']}"
                );
            }

            // Create in-app notification to customer
            Notification::create([
                'user_id' => $shipment->customer_id,
                'shipment_id' => $shipment->id,
                'title' => "Operational Exception: {$exception->exception_type} [{$exception->severity}]",
                'message' => "Shipment #{$shipment->shipment_number} has an active exception: {$exception->description}",
                'is_read' => false,
            ]);

            // Audit Log
            AuditService::log(
                action: 'EXCEPTION_REPORTED',
                entityType: ShipmentException::class,
                entityId: $exception->id,
                oldValues: null,
                newValues: $exception->toArray(),
                userId: $reportedBy,
                ipAddress: $ipAddress
            );

            return $exception;
        });
    }

    /**
     * Advance exception status to 'INVESTIGATING'.
     */
    public function investigateException(
        ShipmentException $exception,
        ?string $investigationNotes = null,
        ?int $userId = null,
        ?string $ipAddress = null
    ): ShipmentException {
        return DB::transaction(function () use ($exception, $investigationNotes, $userId, $ipAddress) {
            $oldValues = $exception->toArray();

            $updatedDescription = $exception->description;
            if ($investigationNotes) {
                $timestamp = Carbon::now()->format('Y-m-d H:i');
                $updatedDescription .= "\n[Investigation Note {$timestamp}]: {$investigationNotes}";
            }

            $exception->update([
                'status' => ShipmentException::STATUS_INVESTIGATING,
                'description' => $updatedDescription,
            ]);

            $shipment = $exception->shipment;

            // In-app Notification for customer
            Notification::create([
                'user_id' => $shipment->customer_id,
                'shipment_id' => $shipment->id,
                'title' => "Exception Investigating: #{$shipment->shipment_number}",
                'message' => "Operations team is currently investigating the {$exception->exception_type} on your shipment.",
                'is_read' => false,
            ]);

            // Audit Log
            AuditService::log(
                action: 'EXCEPTION_INVESTIGATING',
                entityType: ShipmentException::class,
                entityId: $exception->id,
                oldValues: $oldValues,
                newValues: $exception->fresh()->toArray(),
                userId: $userId,
                ipAddress: $ipAddress
            );

            return $exception;
        });
    }

    /**
     * Resolve an exception, recording resolution notes, resolved timestamp, and resolving agent.
     */
    public function resolveException(
        ShipmentException $exception,
        string $resolutionNotes,
        ?int $resolvedBy = null,
        ?string $ipAddress = null
    ): ShipmentException {
        return DB::transaction(function () use ($exception, $resolutionNotes, $resolvedBy, $ipAddress) {
            $oldValues = $exception->toArray();
            $resolvedAt = Carbon::now();
            $resolverId = $resolvedBy ?? auth()->id();

            $timestamp = $resolvedAt->format('Y-m-d H:i');
            $updatedDescription = $exception->description . "\n[Resolved {$timestamp}]: {$resolutionNotes}";

            $exception->update([
                'status' => ShipmentException::STATUS_RESOLVED,
                'description' => $updatedDescription,
                'resolved_at' => $resolvedAt,
                'resolved_by' => $resolverId,
            ]);

            $shipment = $exception->shipment;

            // Re-evaluate delay after resolving exception
            $this->etaService->evaluateDelay($shipment);

            // In-app Notification for customer
            Notification::create([
                'user_id' => $shipment->customer_id,
                'shipment_id' => $shipment->id,
                'title' => "Exception Resolved: {$exception->exception_type}",
                'message' => "The issue on shipment #{$shipment->shipment_number} was resolved. Resolution: {$resolutionNotes}",
                'is_read' => false,
            ]);

            // Audit Log
            AuditService::log(
                action: 'EXCEPTION_RESOLVED',
                entityType: ShipmentException::class,
                entityId: $exception->id,
                oldValues: $oldValues,
                newValues: $exception->fresh()->toArray(),
                userId: $resolverId,
                ipAddress: $ipAddress
            );

            return $exception;
        });
    }
}
