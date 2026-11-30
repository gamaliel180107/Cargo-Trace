<?php

namespace App\Services;

use App\Models\Shipment;
use Carbon\Carbon;

class EtaService
{
    /**
     * Deterministically evaluate and persist shipment delay metrics.
     *
     * Compares estimated_arrival with expected_arrival, assesses against
     * configurable delay threshold, and classifies severity:
     * - 0 to 6 hours: LOW
     * - > 6 to 24 hours: MEDIUM
     * - > 24 hours: HIGH
     */
    public function evaluateDelay(Shipment $shipment, ?Carbon $estimatedArrival = null, ?string $reason = null): Shipment
    {
        if ($estimatedArrival) {
            $shipment->estimated_arrival = $estimatedArrival;
        } elseif (!$shipment->estimated_arrival) {
            $shipment->estimated_arrival = $shipment->expected_arrival;
        }

        $expectedArrival = Carbon::parse($shipment->expected_arrival);
        $estimatedArrival = Carbon::parse($shipment->estimated_arrival);

        $thresholdHours = (float) config('cargotrace.delay_threshold_hours', 12.0);
        $delayHours = 0.00;

        // 1. Calculate schedule slippage between estimated arrival and expected arrival
        if ($estimatedArrival->greaterThan($expectedArrival)) {
            $diffSeconds = $expectedArrival->diffInSeconds($estimatedArrival, false);
            $delayHours = round(max(0, $diffSeconds / 3600), 2);
        }

        // 2. Also check if the present moment (now) has surpassed expected arrival for active shipments
        $now = Carbon::now();
        $terminalStatuses = config('cargotrace.terminal_statuses', ['DELIVERED', 'CANCELLED']);

        if (!in_array($shipment->current_status, $terminalStatuses) && $now->greaterThan($expectedArrival)) {
            $realtimeSlipSeconds = $expectedArrival->diffInSeconds($now, false);
            $realtimeDelayHours = round(max(0, $realtimeSlipSeconds / 3600), 2);

            if ($realtimeDelayHours > $delayHours) {
                $delayHours = $realtimeDelayHours;
            }
        }

        // 3. Apply threshold evaluation & severity assignment
        if ($delayHours >= $thresholdHours) {
            $shipment->is_delayed = true;
            $shipment->delay_hours = $delayHours;
            $shipment->delay_severity = $this->calculateSeverity($delayHours);
            $shipment->delay_reason = $reason 
                ?? $shipment->delay_reason 
                ?? config('cargotrace.default_reasons.generic', 'Estimated arrival exceeds scheduled expected arrival window.');
        } elseif ($delayHours > 0) {
            // Delay exists but within acceptable tolerance threshold
            $shipment->is_delayed = false;
            $shipment->delay_hours = $delayHours;
            $shipment->delay_severity = $this->calculateSeverity($delayHours);
            $shipment->delay_reason = $reason ?? $shipment->delay_reason;
        } else {
            // Strictly on schedule
            $shipment->is_delayed = false;
            $shipment->delay_hours = 0.00;
            $shipment->delay_severity = null;
            $shipment->delay_reason = null;
        }

        $shipment->save();

        return $shipment;
    }

    /**
     * Calculate categorical delay severity according to configured brackets.
     */
    public function calculateSeverity(float $delayHours): ?string
    {
        if ($delayHours <= 0) {
            return null;
        }

        $lowMax = (float) config('cargotrace.severity.low_max_hours', 6.0);
        $mediumMax = (float) config('cargotrace.severity.medium_max_hours', 24.0);

        if ($delayHours <= $lowMax) {
            return Shipment::SEVERITY_LOW;
        }

        if ($delayHours <= $mediumMax) {
            return Shipment::SEVERITY_MEDIUM;
        }

        return Shipment::SEVERITY_HIGH;
    }
}
